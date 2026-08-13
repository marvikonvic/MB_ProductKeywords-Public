<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\CatalogSearch\Model\Indexer\Fulltext as FulltextIndexer;
use Magento\Framework\Indexer\IndexerRegistry;
use Magento\Framework\Lock\LockManagerInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Stdlib\DateTime\DateTime;
use MB\ProductKeywords\Api\JobManagerInterface;
use MB\ProductKeywords\Model\ResourceModel\Job as JobResource;
use MB\ProductKeywords\Model\ResourceModel\Job\CollectionFactory as JobCollectionFactory;
use MB\ProductKeywords\Model\ResourceModel\ProductState\CollectionFactory as StateCollectionFactory;

class JobManager implements JobManagerInterface
{
    private const LOCK_NAME = 'mb_product_keywords_job_processor';

    public function __construct(
        private readonly JobFactory $jobFactory,
        private readonly JobResource $jobResource,
        private readonly JobCollectionFactory $jobCollectionFactory,
        private readonly StateCollectionFactory $stateCollectionFactory,
        private readonly ProductCollectionFactory $productCollectionFactory,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly KeywordGenerator $keywordGenerator,
        private readonly StateManager $stateManager,
        private readonly SerializerInterface $serializer,
        private readonly DateTime $dateTime,
        private readonly Config $config,
        private readonly LockManagerInterface $lockManager,
        private readonly IndexerRegistry $indexerRegistry,
        private readonly LogWriter $logWriter
    ) {
    }

    public function create(string $type, string $source, array $options = [], ?int $adminUserId = null): int
    {
        $job = $this->jobFactory->create();
        $job->setData([
            'job_type' => $type,
            'source' => $source,
            'status' => 'pending',
            'admin_user_id' => $adminUserId,
            'options' => $this->serializer->serialize($options),
            'total_count' => $this->createProductCollection($options, 0)->getSize(),
        ]);
        $this->jobResource->save($job);

        return (int)$job->getId();
    }

    public function processNext(): bool
    {
        if (!$this->lockManager->lock(self::LOCK_NAME, 0)) {
            return false;
        }
        try {
            $job = $this->getNextJob();
            if (!$job) {
                return false;
            }
            $this->processBatch($job);
            return true;
        } finally {
            $this->lockManager->unlock(self::LOCK_NAME);
        }
    }

    private function getNextJob(): ?Job
    {
        $job = $this->jobCollectionFactory->create()
            ->addFieldToFilter('status', ['in' => ['pending', 'running']])
            ->setOrder('job_id', 'ASC')
            ->setPageSize(1)
            ->getFirstItem();

        if ($job->getId()) {
            return $job;
        }

        $pendingStates = $this->stateCollectionFactory->create()
            ->addFieldToFilter('status', 'pending')
            ->setOrder('state_id', 'ASC')
            ->setPageSize($this->config->getBatchSize());
        $productIds = [];
        foreach ($pendingStates as $state) {
            $productIds[] = (int)$state->getData('product_id');
        }
        if ($productIds === []) {
            return null;
        }
        $jobId = $this->create('product_save', 'automatic', ['product_ids' => $productIds]);
        $autoJob = $this->jobFactory->create();
        $this->jobResource->load($autoJob, $jobId);

        return $autoJob->getId() ? $autoJob : null;
    }

    private function processBatch(Job $job): void
    {
        if ((string)$job->getData('status') === 'pending') {
            $job->setData('status', 'running');
            $job->setData('started_at', $this->dateTime->gmtDate());
            $this->jobResource->save($job);
        }

        $options = $this->decodeOptions((string)$job->getData('options'));
        $collection = $this->createProductCollection($options, (int)$job->getData('last_product_id'));
        $collection->setPageSize($this->config->getBatchSize());
        $collection->setCurPage(1);
        $processedInBatch = 0;

        foreach ($collection as $collectionProduct) {
            $productId = (int)$collectionProduct->getId();
            $job->setData('last_product_id', $productId);
            $processedInBatch++;
            try {
                $loaded = $this->productRepository->getById($productId, false, 0, true);
                if (!$loaded instanceof Product) {
                    throw new \RuntimeException('Product repository returned an unsupported product implementation.');
                }
                $result = $this->keywordGenerator->generate(
                    $loaded,
                    (int)$job->getId(),
                    (bool)($options['force'] ?? false)
                );
                $this->incrementResultCount($job, $result->getStatus());
            } catch (\Throwable $exception) {
                $job->setData('error_count', (int)$job->getData('error_count') + 1);
                $this->stateManager->save(
                    $productId,
                    'error',
                    'Keyword generation failed.',
                    (int)$job->getId(),
                    '',
                    '',
                    false,
                    $exception->getMessage()
                );
                $this->logWriter->write(
                    'error',
                    'error',
                    $exception->getMessage(),
                    null,
                    (int)$job->getId(),
                    '',
                    '',
                    ['product_id' => $productId]
                );
            }
            $job->setData('processed_count', (int)$job->getData('processed_count') + 1);
        }

        if ($processedInBatch === 0 || $this->isJobComplete($job, $options)) {
            $this->finish($job);
        } else {
            $this->jobResource->save($job);
        }
    }

    private function createProductCollection(array $options, int $afterProductId): Collection
    {
        $collection = $this->productCollectionFactory->create();
        $collection->addFieldToFilter('entity_id', ['gt' => $afterProductId]);
        $collection->setOrder('entity_id', 'ASC');
        if (!empty($options['product_ids']) && is_array($options['product_ids'])) {
            $collection->addIdFilter(array_map('intval', $options['product_ids']));
        }

        return $collection;
    }

    private function decodeOptions(string $options): array
    {
        try {
            $decoded = $this->serializer->unserialize($options);
        } catch (\InvalidArgumentException) {
            return [];
        }
        return is_array($decoded) ? $decoded : [];
    }

    private function incrementResultCount(Job $job, string $status): void
    {
        $field = match ($status) {
            'generated' => 'generated_count',
            'waiting_for_product_data', 'waiting_for_product_attributes', 'pending' => 'waiting_count',
            'skipped', 'manually_protected' => 'skipped_count',
            default => 'unchanged_count',
        };
        $job->setData($field, (int)$job->getData($field) + 1);
    }

    private function isJobComplete(Job $job, array $options): bool
    {
        return $this->createProductCollection($options, (int)$job->getData('last_product_id'))->getSize() === 0;
    }

    private function finish(Job $job): void
    {
        $status = (int)$job->getData('error_count') > 0 ? 'completed_with_errors' : 'completed';
        $job->setData('status', $status);
        $job->setData('finished_at', $this->dateTime->gmtDate());
        $this->jobResource->save($job);

        $indexer = $this->indexerRegistry->get(FulltextIndexer::INDEXER_ID);
        if ($this->config->shouldAutoReindex()) {
            $indexer->reindexAll();
        } else {
            $indexer->invalidate();
        }
    }
}
