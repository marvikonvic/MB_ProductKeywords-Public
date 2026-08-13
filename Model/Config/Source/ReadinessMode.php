<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class ReadinessMode implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'use_when_available', 'label' => __('Use Filterable Attributes When Available')],
            ['value' => 'require_filterable', 'label' => __('Require Filterable Attributes')],
            ['value' => 'no_attributes_required', 'label' => __('No Product Attributes Required')],
        ];
    }
}
