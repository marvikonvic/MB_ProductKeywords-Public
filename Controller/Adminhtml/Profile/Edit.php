<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Profile;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action
{
    public const ADMIN_RESOURCE='MB_ProductKeywords::profiles_save';
    public function __construct(Context $context, private readonly PageFactory $pageFactory)
    {
        parent::__construct($context);
    }
    public function execute():Page
    {
        $page=$this->pageFactory->create();
        $page->setActiveMenu('MB_ProductKeywords::profiles_view');
        $page->getConfig()->getTitle()->prepend((int)$this->getRequest()->getParam('profile_id')?__('Edit Readiness Profile'):__('New Readiness Profile'));
        return $page;
    }
}
