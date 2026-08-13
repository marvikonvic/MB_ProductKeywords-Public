<?php
declare(strict_types=1);
namespace MB\ProductKeywords\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class RuleType implements OptionSourceInterface
{
    public function toOptionArray():array
    {
        return [['value'=>'category','label'=>__('Category')],['value'=>'attribute_set','label'=>__('Attribute Set')]];
    }
}
