<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\ResourceModel\Rule;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(\MB\ProductKeywords\Model\Rule::class, \MB\ProductKeywords\Model\ResourceModel\Rule::class);
    }
}
