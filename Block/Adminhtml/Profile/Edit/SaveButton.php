<?php
declare(strict_types=1);
namespace MB\ProductKeywords\Block\Adminhtml\Profile\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveButton implements ButtonProviderInterface
{
    public function getButtonData():array
    {
        return ['label'=>__('Save Profile'),'class'=>'save primary','data_attribute'=>['mage-init'=>['button'=>['event'=>'save']]],'sort_order'=>90];
    }
}
