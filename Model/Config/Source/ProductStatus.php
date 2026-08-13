<?php
declare(strict_types=1);
namespace MB\ProductKeywords\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class ProductStatus implements OptionSourceInterface
{
    public function toOptionArray():array
    {
        return [['value'=>'waiting_for_product_data','label'=>__('Waiting for Product Data')],['value'=>'waiting_for_product_attributes','label'=>__('Waiting for Product Attributes')],['value'=>'pending','label'=>__('Pending')],['value'=>'generated','label'=>__('Generated')],['value'=>'skipped','label'=>__('Skipped')],['value'=>'manually_protected','label'=>__('Manually Protected')],['value'=>'error','label'=>__('Error')]];
    }
}
