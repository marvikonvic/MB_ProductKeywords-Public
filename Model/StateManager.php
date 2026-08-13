<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Framework\Stdlib\DateTime\DateTime;
use MB\ProductKeywords\Model\ResourceModel\ProductState as ProductStateResource;
use MB\ProductKeywords\Model\ResourceModel\ProductState\CollectionFactory;

class StateManager
{
    public function __construct(
        private readonly ProductStateFactory $stateFactory,
        private readonly ProductStateResource $stateResource,
        private readonly CollectionFactory $collectionFactory,
        private readonly DateTime $dateTime
    ) {
    }

    public function get(int $productId, int $storeId = 0): ?ProductState
    {
        $state = $this->collectionFactory->create()
            ->addFieldToFilter('product_id', $productId)
            ->addFieldToFilter('store_id', $storeId)
            ->setPageSize(1)
            ->getFirstItem();

        return $state->getId() ? $state : null;
    }

    public function save(
        int $productId,
        string $status,
        string $reason,
        int $jobId = 0,
        string $sourceHash = '',
        string $resultHash = '',
        bool $hasAttributeValues = false,
        string $error = ''
    ): ProductState {
        $state = $this->get($productId) ?? $this->stateFactory->create();
        $data = [
            'product_id' => $productId,
            'store_id' => 0,
            'status' => $status,
            'reason' => $reason,
            'has_attribute_values' => $hasAttributeValues ? 1 : 0,
            'processed_at' => $this->dateTime->gmtDate(),
        ];
        if ($jobId > 0) {
            $data['last_job_id'] = $jobId;
        }
        if ($sourceHash !== '') {
            $data['source_hash'] = $sourceHash;
        }
        if ($resultHash !== '') {
            $data['result_hash'] = $resultHash;
        }
        $data['last_error'] = $error !== '' ? $error : null;
        $state->addData($data);
        $this->stateResource->save($state);

        return $state;
    }

    public function markPending(int $productId, string $reason, int $jobId = 0): ProductState
    {
        $state = $this->get($productId) ?? $this->stateFactory->create();
        if ((string)$state->getData('status') === 'manually_protected') {
            return $state;
        }
        $state->addData([
            'product_id' => $productId,
            'store_id' => 0,
            'status' => 'pending',
            'reason' => $reason,
            'last_job_id' => $jobId ?: $state->getData('last_job_id'),
            'last_error' => null,
        ]);
        $this->stateResource->save($state);

        return $state;
    }

    public function setProtection(int $productId, bool $protected): ProductState
    {
        $state = $this->get($productId) ?? $this->stateFactory->create();
        $state->addData([
            'product_id' => $productId,
            'store_id' => 0,
            'status' => $protected ? 'manually_protected' : 'pending',
            'reason' => $protected ? 'Product is manually protected.' : 'Manual protection was removed.',
            'last_error' => null,
        ]);
        $this->stateResource->save($state);

        return $state;
    }
}
