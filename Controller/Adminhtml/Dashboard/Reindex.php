<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Dashboard;

use Magento\Backend\App\Action;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Indexer\IndexerRegistry;
use Magento\CatalogSearch\Model\Indexer\Fulltext;

class Reindex extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE='MB_ProductKeywords::reindex';
    public function __construct(\Magento\Backend\App\Action\Context $context, private readonly IndexerRegistry $indexerRegistry)
    {
        parent::__construct($context);
    }
    public function execute():Redirect
    {
        $this->indexerRegistry->get(Fulltext::INDEXER_ID)->reindexAll();
        $this->messageManager->addSuccessMessage(__('Catalog Search was reindexed.'));
        return $this->resultRedirectFactory->create()->setPath('*/*/index');
    }
}
