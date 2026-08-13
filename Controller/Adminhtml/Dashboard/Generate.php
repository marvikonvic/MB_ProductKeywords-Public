<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Dashboard;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Auth\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use MB\ProductKeywords\Api\JobManagerInterface;
use MB\ProductKeywords\Model\AuditWriter;

class Generate extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'MB_ProductKeywords::generate';

    public function __construct(
        Context $context,
        private readonly JobManagerInterface $jobManager,
        private readonly Session $authSession,
        private readonly AuditWriter $auditWriter
    ) { parent::__construct($context);
    }

    protected function _isAllowed(): bool
    {
        $force = (bool)$this->getRequest()->getParam('force');
        return $this->_authorization->isAllowed($force ? 'MB_ProductKeywords::force' : self::ADMIN_RESOURCE);
    }

    public function execute(): Redirect
    {
        $force = (bool)$this->getRequest()->getParam('force');
        $productId = (int)$this->getRequest()->getParam('product_id');
        $options = ['force' => $force];
        if ($productId > 0) {
            $options['product_ids'] = [$productId];
        }
        $user = $this->authSession->getUser();
        $adminUserId = $user ? (int)$user->getId() : null;
        $jobId = $this->jobManager->create($force ? 'force_regenerate' : 'generate', 'admin', $options, $adminUserId);
        $this->auditWriter->write('create_job', 'job', $jobId, $adminUserId, $options);
        $this->messageManager->addSuccessMessage(__('Job #%1 was queued.', $jobId));
        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
