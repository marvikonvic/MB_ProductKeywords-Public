<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Controller\Adminhtml\Dashboard;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use MB\ProductKeywords\Api\KeywordGeneratorInterface;

class Preview extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'MB_ProductKeywords::dashboard';

    public function __construct(
        Context $context,
        private readonly JsonFactory $jsonFactory,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly KeywordGeneratorInterface $generator
    ) { parent::__construct($context);
    }

    public function execute(): Json
    {
        $result = $this->jsonFactory->create();
        try {
            $productId = (int)$this->getRequest()->getParam('product_id');
            $product = $this->productRepository->getById($productId, false, 0, true);
            if (!$product instanceof Product) {
                throw new \RuntimeException('Unsupported product implementation.');
            }
            $preview = $this->generator->preview($product);
            return $result->setData([
                'status' => $preview->getStatus(),
                'reason' => $preview->getReason(),
                'keywords' => $preview->getKeywords(),
                'details' => $preview->getDetails(),
            ]);
        } catch (\Throwable $exception) {
            return $result->setHttpResponseCode(400)->setData(['error' => true, 'message' => $exception->getMessage()]);
        }
    }
}
