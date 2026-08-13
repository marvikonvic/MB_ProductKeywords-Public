<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\ResourceModel\Log;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(\MB\ProductKeywords\Model\Log::class, \MB\ProductKeywords\Model\ResourceModel\Log::class);
    }
}
