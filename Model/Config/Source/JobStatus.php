<?php
declare(strict_types=1);
namespace MB\ProductKeywords\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class JobStatus implements OptionSourceInterface
{
    public function toOptionArray():array
    {
        return [['value'=>'pending','label'=>__('Pending')],['value'=>'running','label'=>__('Running')],['value'=>'completed','label'=>__('Completed')],['value'=>'completed_with_errors','label'=>__('Completed with Errors')],['value'=>'failed','label'=>__('Failed')]];
    }
}
