<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\Data;

class AttributeValueResult
{
    public function __construct(
        private readonly array $values,
        private readonly array $eligibleCodes,
        private readonly array $excluded,
        private readonly array $missingCodes
    ) {
    }

    public function getValues(): array
    {
        return $this->values;
    }
    public function getEligibleCodes(): array
    {
        return $this->eligibleCodes;
    }
    public function getExcluded(): array
    {
        return $this->excluded;
    }
    public function getMissingCodes(): array
    {
        return $this->missingCodes;
    }
}
