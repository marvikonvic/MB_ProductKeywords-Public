<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Job extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('mb_product_keywords_job', 'job_id');
    }
}
