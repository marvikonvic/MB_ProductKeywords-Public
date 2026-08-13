<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\Data;

class ReadinessResult
{
    public function __construct(
        private readonly bool $ready,
        private readonly string $status,
        private readonly array $reasons
    ) {
    }

    public function isReady(): bool
    {
        return $this->ready;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getReasons(): array
    {
        return $this->reasons;
    }
}
