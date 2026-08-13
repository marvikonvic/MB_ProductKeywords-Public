<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Cron;

use MB\ProductKeywords\Api\JobManagerInterface;
use MB\ProductKeywords\Model\Config;

class ProcessJobs
{
    public function __construct(
        private readonly Config $config,
        private readonly JobManagerInterface $jobManager
    ) {
    }

    public function execute(): void
    {
        if ($this->config->isEnabled()) {
            $this->jobManager->processNext();
        }
    }
}
