<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Observer;

use Magento\Catalog\Model\Product;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use MB\ProductKeywords\Model\Config;
use MB\ProductKeywords\Model\StateManager;

class QueueProductAfterSave implements ObserverInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly StateManager $stateManager
    ) {
    }

    public function execute(Observer $observer): void
    {
        if (!$this->config->isEnabled() || !$this->config->shouldQueueOnSave()) {
            return;
        }
        $product = $observer->getEvent()->getProduct();
        if (!$product instanceof Product || !(int)$product->getId()) {
            return;
        }
        $this->stateManager->markPending((int)$product->getId(), 'Queued after product save.');
    }
}
