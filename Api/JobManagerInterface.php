<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Api;

interface JobManagerInterface
{
    public function create(string $type, string $source, array $options = [], ?int $adminUserId = null): int;

    public function processNext(): bool;
}
