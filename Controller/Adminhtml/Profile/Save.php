<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Profile;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Auth\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use MB\ProductKeywords\Model\AuditWriter;
use MB\ProductKeywords\Model\ProfileFactory;
use MB\ProductKeywords\Model\ResourceModel\Profile as ProfileResource;

class Save extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE='MB_ProductKeywords::profiles_save';
    public function __construct(Context $context, private readonly ProfileFactory $profileFactory, private readonly ProfileResource $profileResource, private readonly Session $authSession, private readonly AuditWriter $auditWriter)
    {
        parent::__construct($context);
    }
    public function execute():Redirect
    {
        $redirect=$this->resultRedirectFactory->create();
        $data=(array)$this->getRequest()->getPostValue();
        $id=(int)($data['profile_id']??0);
        $profile=$this->profileFactory->create();
        if ($id) {
            $this->profileResource->load($profile, $id);
        }
        $mode=(string)($data['mode']??'');
        if ((int)($data['attribute_set_id']??0)<=0 || !in_array($mode, ['require_filterable','use_when_available','no_attributes_required'], true)) {
            $this->messageManager->addErrorMessage(__('Attribute Set and a valid mode are required.'));
            return $redirect->setPath('*/*/edit', ['profile_id'=>$id]);
        }
        $profile->addData(['attribute_set_id'=>(int)$data['attribute_set_id'],'mode'=>$mode,'required_attribute_codes'=>trim((string)($data['required_attribute_codes']??'')),'is_active'=>(int)($data['is_active']??0)]);
        try {
            $this->profileResource->save($profile);

        } catch (\Throwable $exception) {
            $this->messageManager->addErrorMessage(__('A profile for this Attribute Set already exists or could not be saved.'));
            return $redirect->setPath('*/*/edit', ['profile_id'=>$id]);
        }
        $user=$this->authSession->getUser();
        $this->auditWriter->write($id?'update':'create', 'profile', (int)$profile->getId(), $user?(int)$user->getId():null);
        $this->messageManager->addSuccessMessage(__('The readiness profile was saved.'));
        return $redirect->setPath('*/*/index');
    }
}
