<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Framework\Model\AbstractModel;

class Log extends AbstractModel
{
    protected function _construct(): void
    {
        $this->_init(\MB\ProductKeywords\Model\ResourceModel\Log::class);
    }
}
