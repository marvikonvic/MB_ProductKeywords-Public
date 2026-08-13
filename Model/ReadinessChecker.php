<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use MB\ProductKeywords\Model\Data\AttributeValueResult;
use MB\ProductKeywords\Model\Data\ReadinessResult;

class ReadinessChecker
{
    public function __construct(
        private readonly Config $config,
        private readonly ProfileResolver $profileResolver
    ) {
    }

    public function check(Product $product, AttributeValueResult $attributeResult): ReadinessResult
    {
        $dataReasons = [];
        if ($this->config->enabledOnly() && (int)$product->getStatus() !== Status::STATUS_ENABLED) {
            $dataReasons[] = 'Product is disabled.';
        }
        if ($this->config->visibleOnly()
            && (int)$product->getVisibility() === Visibility::VISIBILITY_NOT_VISIBLE
        ) {
            $dataReasons[] = 'Product is not individually visible.';
        }
        if ($this->config->requireDescription() && trim((string)$product->getDescription()) === '') {
            $dataReasons[] = 'Description is missing.';
        }
        if ($this->config->requireBaseImage()) {
            $image = trim((string)$product->getData('image'));
            if ($image === '' || $image === 'no_selection') {
                $dataReasons[] = 'Base image is missing.';
            }
        }
        if ($dataReasons !== []) {
            return new ReadinessResult(false, 'waiting_for_product_data', $dataReasons);
        }

        $profile = $this->profileResolver->resolve((int)$product->getAttributeSetId());
        $mode = $profile['mode'];
        if ($mode === 'no_attributes_required') {
            return new ReadinessResult(true, 'pending', []);
        }

        $eligibleCodes = $attributeResult->getEligibleCodes();
        if ($eligibleCodes === []) {
            return new ReadinessResult(true, 'pending', ['No eligible filterable attributes exist in the Attribute Set.']);
        }

        if ($mode === 'require_filterable') {
            $requiredCodes = $profile['required_codes'] ?: $eligibleCodes;
            $missing = array_values(array_intersect($requiredCodes, $attributeResult->getMissingCodes()));
            if ($missing !== []) {
                return new ReadinessResult(
                    false,
                    'waiting_for_product_attributes',
                    ['Missing required attributes: ' . implode(', ', $missing)]
                );
            }
        }

        return new ReadinessResult(true, 'pending', []);
    }
}
