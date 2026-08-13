<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Block\Adminhtml\Rule\Edit;

use Magento\Backend\Block\Widget\Context;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class BackButton implements ButtonProviderInterface
{
    public function __construct(private readonly Context $context)
    {
    }
    public function getButtonData():array
    {
        return ['label'=>__('Back'),'on_click'=>sprintf("location.href = '%s';", $this->context->getUrlBuilder()->getUrl('*/*/index')),'class'=>'back','sort_order'=>10];
    }
}
