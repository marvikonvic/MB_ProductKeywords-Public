<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Rule;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Auth\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use MB\ProductKeywords\Model\AuditWriter;
use MB\ProductKeywords\Model\ResourceModel\Rule as RuleResource;
use MB\ProductKeywords\Model\RuleFactory;

class Delete extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'MB_ProductKeywords::rules_delete';
    public function __construct(Context $context, private readonly RuleFactory $ruleFactory, private readonly RuleResource $ruleResource, private readonly Session $authSession, private readonly AuditWriter $auditWriter)
    {
        parent::__construct($context);
    }
    public function execute(): Redirect
    {
        $id=(int)$this->getRequest()->getParam('rule_id');
        $rule=$this->ruleFactory->create();
        $this->ruleResource->load($rule, $id);
        if ($rule->getId()) {
            $name=(string)$rule->getData('name');
            $this->ruleResource->delete($rule);
            $user=$this->authSession->getUser();
            $this->auditWriter->write('delete', 'rule', $id, $user?(int)$user->getId():null, ['name'=>$name]);
            $this->messageManager->addSuccessMessage(__('The rule was deleted.'));
        }
        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
