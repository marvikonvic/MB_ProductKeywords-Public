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

class Delete extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE='MB_ProductKeywords::profiles_delete';
    public function __construct(Context $context, private readonly ProfileFactory $profileFactory, private readonly ProfileResource $profileResource, private readonly Session $authSession, private readonly AuditWriter $auditWriter)
    {
        parent::__construct($context);
    }
    public function execute():Redirect
    {
        $id=(int)$this->getRequest()->getParam('profile_id');
        $profile=$this->profileFactory->create();
        $this->profileResource->load($profile, $id);
        if ($profile->getId()) {
            $this->profileResource->delete($profile);
            $user=$this->authSession->getUser();
            $this->auditWriter->write('delete', 'profile', $id, $user?(int)$user->getId():null);
            $this->messageManager->addSuccessMessage(__('The readiness profile was deleted.'));

        }return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
