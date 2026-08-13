<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\ResourceModel;

use Magento\Framework\App\ResourceConnection;

class LogManagement
{
    public function __construct(private readonly ResourceConnection $resourceConnection)
    {
    }

    public function deleteOlderThan(string $date): int
    {
        $connection = $this->resourceConnection->getConnection();
        $deleted = $connection->delete(
            $this->resourceConnection->getTableName('mb_product_keywords_log'),
            $connection->quoteInto('created_at < ?', $date)
        );
        $deleted += $connection->delete(
            $this->resourceConnection->getTableName('mb_product_keywords_audit'),
            $connection->quoteInto('created_at < ?', $date)
        );

        return $deleted;
    }
}
