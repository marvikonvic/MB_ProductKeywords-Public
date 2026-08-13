<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Cron;

use Magento\Framework\Stdlib\DateTime\DateTime;
use MB\ProductKeywords\Model\Config;
use MB\ProductKeywords\Model\ResourceModel\LogManagement;

class CleanupLogs
{
    public function __construct(
        private readonly Config $config,
        private readonly DateTime $dateTime,
        private readonly LogManagement $logManagement
    ) {
    }

    public function execute(): void
    {
        $cutoff = $this->dateTime->gmtDate('Y-m-d H:i:s', '-' . $this->config->getRetentionDays() . ' days');
        $this->logManagement->deleteOlderThan($cutoff);
    }
}
