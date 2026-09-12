<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const PREFIX = 'mb_product_keywords/';

    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    public function isEnabled(): bool
    {
        return $this->flag('general/enabled');
    }
    public function getGenerationMode(): string
    {
        return $this->value('general/generation_mode') ?: 'generate_once';
    }
    public function shouldQueueOnSave(): bool
    {
        return $this->flag('general/queue_on_save');
    }
    public function requireDescription(): bool
    {
        return $this->flag('readiness/require_description');
    }
    public function requireBaseImage(): bool
    {
        return $this->flag('readiness/require_base_image');
    }
    public function getDefaultReadinessMode(): string
    {
        return $this->value('readiness/default_mode') ?: 'use_when_available';
    }
    public function enabledOnly(): bool
    {
        return $this->flag('readiness/enabled_only');
    }
    public function visibleOnly(): bool
    {
        return $this->flag('readiness/visible_only');
    }
    public function shouldAutoReindex(): bool
    {
        return $this->flag('processing/auto_reindex');
    }
    public function detailedLogging(): bool
    {
        return $this->flag('logging/detailed');
    }
    public function logUnchanged(): bool
    {
        return $this->flag('logging/log_unchanged');
    }

    public function getBatchSize(): int
    {
        return max(1, min(1000, (int)$this->value('processing/batch_size')));
    }

    public function getRetentionDays(): int
    {
        return max(1, (int)$this->value('logging/retention_days'));
    }

    public function getExcludedAttributeCodes(): array
    {
        $raw = $this->value('general/excluded_attribute_codes');
        $codes = preg_split('/[\s,;]+/u', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $codes[] = 'keywords';

        return array_values(array_unique(array_map('trim', $codes)));
    }

    public function getExcludedAttributeSetIds(): array
    {
        $values = explode(',', $this->value('general/excluded_attribute_set_ids'));

        return array_values(array_unique(array_filter(
            array_map('intval', $values),
            static fn (int $id): bool => $id > 0
        )));
    }

    private function flag(string $path): bool
    {
        return $this->scopeConfig->isSetFlag(self::PREFIX . $path, ScopeInterface::SCOPE_STORE, 0);
    }

    private function value(string $path): string
    {
        return (string)$this->scopeConfig->getValue(self::PREFIX . $path, ScopeInterface::SCOPE_STORE, 0);
    }
}
