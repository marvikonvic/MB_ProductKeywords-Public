<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class GenerationMode implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'generate_once', 'label' => __('Generate Only Once')],
            ['value' => 'empty_only', 'label' => __('Generate Only When Keywords Is Empty')],
            ['value' => 'source_changes', 'label' => __('Regenerate When Source Data Changes')],
        ];
    }
}
