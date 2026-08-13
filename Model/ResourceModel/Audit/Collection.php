<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\ResourceModel\Audit;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(\MB\ProductKeywords\Model\Audit::class, \MB\ProductKeywords\Model\ResourceModel\Audit::class);
    }
}
