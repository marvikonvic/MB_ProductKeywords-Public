<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Rule;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Auth\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Serialize\SerializerInterface;
use MB\ProductKeywords\Model\AuditWriter;
use MB\ProductKeywords\Model\ResourceModel\Rule as RuleResource;
use MB\ProductKeywords\Model\RuleFactory;

class Save extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'MB_ProductKeywords::rules_save';
    public function __construct(Context $context, private readonly RuleFactory $ruleFactory, private readonly RuleResource $ruleResource, private readonly SerializerInterface $serializer, private readonly Session $authSession, private readonly AuditWriter $auditWriter)
    {
        parent::__construct($context);
    }
    public function execute(): Redirect
    {
        $redirect=$this->resultRedirectFactory->create();
        $data=(array)$this->getRequest()->getPostValue();
        $id=(int)($data['rule_id']??0);
        $rule=$this->ruleFactory->create();
        if ($id) {
            $this->ruleResource->load($rule, $id);
            if (!$rule->getId()) {
                $this->messageManager->addErrorMessage(__('The rule no longer exists.'));
                return $redirect->setPath('*/*/index');
            }
        }
        $type=in_array(($data['rule_type']??''), ['category','attribute_set'], true)?(string)$data['rule_type']:'';
        $targetField=$type==='category'?'category_ids':'attribute_set_ids';
        $targets=array_values(array_unique(array_filter(array_map('intval', (array)($data[$targetField]??[])))));
        if (trim((string)($data['name']??''))==='' || $type==='' || $targets===[] || trim((string)($data['keywords']??''))==='') {
            $this->messageManager->addErrorMessage(__('Name, type, targets, and keywords are required.'));
            return $redirect->setPath('*/*/edit', ['rule_id'=>$id]);
        }
        $rule->addData(['name'=>trim((string)$data['name']),'rule_type'=>$type,'target_ids'=>$this->serializer->serialize($targets),'keywords'=>trim((string)$data['keywords']),'priority'=>max(0, (int)($data['priority']??100)),'is_active'=>(int)($data['is_active']??0),'apply_to_children'=>$type==='category'?(int)($data['apply_to_children']??0):0]);
        $this->ruleResource->save($rule);
        $user=$this->authSession->getUser();
        $this->auditWriter->write($id?'update':'create', 'rule', (int)$rule->getId(), $user?(int)$user->getId():null, ['name'=>$rule->getData('name')]);
        $this->messageManager->addSuccessMessage(__('The rule was saved.'));
        return $redirect->setPath('*/*/index');
    }
}
