<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Catalog\Model\Product;
use Magento\Framework\Serialize\SerializerInterface;
use MB\ProductKeywords\Model\ResourceModel\Log as LogResource;

class LogWriter
{
    public function __construct(
        private readonly LogFactory $logFactory,
        private readonly LogResource $logResource,
        private readonly SerializerInterface $serializer,
        private readonly Config $config
    ) {
    }

    public function write(
        string $level,
        string $action,
        string $reason,
        ?Product $product = null,
        int $jobId = 0,
        string $oldKeywords = '',
        string $newKeywords = '',
        array $context = []
    ): void {
        if ($action === 'unchanged' && !$this->config->logUnchanged()) {
            return;
        }
        $log = $this->logFactory->create();
        $log->setData([
            'job_id' => $jobId ?: null,
            'product_id' => $product ? (int)$product->getId() : null,
            'sku' => $product ? (string)$product->getSku() : null,
            'level' => $level,
            'action' => $action,
            'reason' => $reason,
            'old_keywords' => $this->config->detailedLogging() ? $oldKeywords : null,
            'new_keywords' => $this->config->detailedLogging() ? $newKeywords : null,
            'context' => $context !== [] ? $this->serializer->serialize($context) : null,
        ]);
        $this->logResource->save($log);
    }
}
