<?php
declare(strict_types=1);
namespace MB\ProductKeywords\Controller\Adminhtml\State;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE='MB_ProductKeywords::states';
    public function __construct(Context $context, private readonly PageFactory $pageFactory)
    {
        parent::__construct($context);
    }public function execute():Page
    {
        $page=$this->pageFactory->create();
        $page->setActiveMenu('MB_ProductKeywords::states');
        $page->getConfig()->getTitle()->prepend(__('Product Keyword Statuses'));
        return $page;
    }
}
