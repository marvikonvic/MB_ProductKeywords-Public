<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use MB\ProductKeywords\Model\ResourceModel\Job\CollectionFactory as JobCollectionFactory;
use MB\ProductKeywords\Model\ResourceModel\ProductState\CollectionFactory as StateCollectionFactory;
use MB\ProductKeywords\Model\ResourceModel\Rule\CollectionFactory as RuleCollectionFactory;

class Dashboard extends Template
{
    public function __construct(
        Context $context,
        private readonly StateCollectionFactory $stateCollectionFactory,
        private readonly JobCollectionFactory $jobCollectionFactory,
        private readonly RuleCollectionFactory $ruleCollectionFactory,
        array $data = []
    ) { parent::__construct($context, $data);
    }

    public function getStatusCounts(): array
    {
        $counts = [];
        $collection = $this->stateCollectionFactory->create();
        $collection->getSelect()->reset(\Magento\Framework\DB\Select::COLUMNS)
            ->columns(['status', 'count' => new \Zend_Db_Expr('COUNT(*)')])
            ->group('status');
        foreach ($collection as $item) {
            $counts[(string)$item->getData('status')] = (int)$item->getData('count');
        }
        return $counts;
    }

    public function getActiveRuleCount(): int
    {
        return (int)$this->ruleCollectionFactory->create()->addFieldToFilter('is_active', 1)->getSize();
    }

    public function getLatestJob(): ?\MB\ProductKeywords\Model\Job
    {
        $job = $this->jobCollectionFactory->create()->setOrder('job_id', 'DESC')->setPageSize(1)->getFirstItem();
        return $job->getId() ? $job : null;
    }
}
