<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Profile;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\Result\Forward;

class NewAction extends Action
{
    public const ADMIN_RESOURCE='MB_ProductKeywords::profiles_save';
    public function execute():Forward
    {
        return $this->resultFactory->create(\Magento\Framework\Controller\ResultFactory::TYPE_FORWARD)->forward('edit');
    }
}
