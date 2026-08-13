<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\Data;

class GenerationResult
{
    public function __construct(
        private readonly string $status,
        private readonly string $keywords,
        private readonly string $reason,
        private readonly array $details = []
    ) {
    }

    public function getStatus(): string
    {
        return $this->status;
    }
    public function getKeywords(): string
    {
        return $this->keywords;
    }
    public function getReason(): string
    {
        return $this->reason;
    }
    public function getDetails(): array
    {
        return $this->details;
    }
}
