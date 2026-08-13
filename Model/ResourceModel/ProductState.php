<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class ProductState extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('mb_product_keywords_product', 'state_id');
    }
}
