<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Rule;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;
use MB\ProductKeywords\Model\RuleFactory;
use MB\ProductKeywords\Model\ResourceModel\Rule as RuleResource;

class Edit extends Action
{
    public const ADMIN_RESOURCE = 'MB_ProductKeywords::rules_save';
    public function __construct(Context $context, private readonly PageFactory $pageFactory, private readonly RuleFactory $ruleFactory, private readonly RuleResource $ruleResource, private readonly Registry $registry)
    {
        parent::__construct($context);
    }
    public function execute(): Page
    {
        $rule=$this->ruleFactory->create();
        $id=(int)$this->getRequest()->getParam('rule_id');
        if ($id) {
            $this->ruleResource->load($rule, $id);
            if (!$rule->getId()) {
                throw new \Magento\Framework\Exception\NoSuchEntityException(__('The rule no longer exists.'));
            }
        }
        $this->registry->register('mb_product_keywords_rule', $rule);
        $page=$this->pageFactory->create();
        $page->setActiveMenu('MB_ProductKeywords::rules_view');
        $page->getConfig()->getTitle()->prepend($id ? __('Edit Rule') : __('New Rule'));
        return $page;
    }
}
