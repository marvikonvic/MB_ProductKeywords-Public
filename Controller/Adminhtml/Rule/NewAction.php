<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Rule;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\Result\Forward;

class NewAction extends Action
{
    public const ADMIN_RESOURCE = 'MB_ProductKeywords::rules_save';
    public function execute(): Forward
    {
        return $this->resultFactory->create(\Magento\Framework\Controller\ResultFactory::TYPE_FORWARD)->forward('edit');
    }
}
