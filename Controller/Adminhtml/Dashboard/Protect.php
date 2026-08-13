<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Dashboard;

use Magento\Backend\App\Action;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use MB\ProductKeywords\Model\StateManager;

class Protect extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE='MB_ProductKeywords::generate';
    public function __construct(\Magento\Backend\App\Action\Context $context, private readonly StateManager $stateManager)
    {
        parent::__construct($context);
    }
    public function execute():Redirect
    {
        $productId=(int)$this->getRequest()->getParam('product_id');
        $protect=(bool)$this->getRequest()->getParam('protect');
        if ($productId>0) {
            $this->stateManager->setProtection($productId, $protect);
            $this->messageManager->addSuccessMessage($protect?__('Product was protected.'):__('Product protection was removed.'));

        }return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
