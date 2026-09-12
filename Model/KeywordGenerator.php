<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\Framework\Serialize\SerializerInterface;
use MB\ProductKeywords\Api\KeywordGeneratorInterface;
use MB\ProductKeywords\Model\Data\GenerationResult;

class KeywordGenerator implements KeywordGeneratorInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly KeywordNormalizer $normalizer,
        private readonly AttributeValueProvider $attributeValueProvider,
        private readonly ReadinessChecker $readinessChecker,
        private readonly RuleMatcher $ruleMatcher,
        private readonly KeywordLengthResolver $lengthResolver,
        private readonly ProductResource $productResource,
        private readonly StateManager $stateManager,
        private readonly LogWriter $logWriter,
        private readonly SerializerInterface $serializer
    ) {
    }

    public function preview(Product $product): GenerationResult
    {
        return $this->build($product, 0, true, true);
    }

    public function generate(Product $product, int $jobId = 0, bool $force = false): GenerationResult
    {
        return $this->build($product, $jobId, $force, false);
    }

    private function build(Product $product, int $jobId, bool $force, bool $preview): GenerationResult
    {
        if (!$this->config->isEnabled()) {
            return new GenerationResult('skipped', '', 'Module is disabled.');
        }

        if (in_array((int)$product->getAttributeSetId(), $this->config->getExcludedAttributeSetIds(), true)) {
            $reason = 'Product attribute set is excluded from keyword generation.';
            if (!$preview) {
                $this->logWriter->write('info', 'skipped', $reason, $product, $jobId);
            }

            return new GenerationResult('skipped', (string)$product->getData('keywords'), $reason);
        }

        $attributeResult = $this->attributeValueProvider->collect($product);
        $readiness = $this->readinessChecker->check($product, $attributeResult);
        $rules = $this->ruleMatcher->match($product);
        $details = [
            'name_values' => $this->normalizer->fromName((string)$product->getName()),
            'model_values' => $this->attributeValueProvider->getModelValues($product),
            'attribute_values' => $attributeResult->getValues(),
            'eligible_attribute_codes' => $attributeResult->getEligibleCodes(),
            'excluded_attributes' => $attributeResult->getExcluded(),
            'missing_attribute_codes' => $attributeResult->getMissingCodes(),
            'attribute_set_values' => $rules['attribute_set'],
            'category_values' => $rules['category'],
            'matched_rule_ids' => $rules['rule_ids'],
            'readiness_reasons' => $readiness->getReasons(),
        ];
        $sourceHash = hash('sha256', $this->serializer->serialize($details));

        if (!$readiness->isReady()) {
            $reason = implode(' ', $readiness->getReasons());
            if (!$preview) {
                $this->stateManager->save(
                    (int)$product->getId(),
                    $readiness->getStatus(),
                    $reason,
                    $jobId,
                    $sourceHash,
                    '',
                    $attributeResult->getValues() !== []
                );
                $this->logWriter->write('info', 'waiting', $reason, $product, $jobId, '', '', $details);
            }
            return new GenerationResult($readiness->getStatus(), '', $reason, $details);
        }

        $existingState = $this->stateManager->get((int)$product->getId());
        $existingKeywords = trim((string)$product->getData('keywords'));
        $skipReason = $this->getSkipReason($existingState, $existingKeywords, $sourceHash, $force);
        if ($skipReason !== '' && !$preview) {
            $skipStatus = $existingState
                && (string)$existingState->getData('status') === 'manually_protected'
                ? 'manually_protected'
                : 'skipped';
            $this->stateManager->save(
                (int)$product->getId(),
                $skipStatus,
                $skipReason,
                $jobId,
                $sourceHash,
                $existingState ? (string)$existingState->getData('result_hash') : '',
                $attributeResult->getValues() !== []
            );
            $this->logWriter->write('info', 'skipped', $skipReason, $product, $jobId, $existingKeywords, '', $details);
            return new GenerationResult($skipStatus, $existingKeywords, $skipReason, $details);
        }

        $values = array_merge(
            array_slice($details['name_values'], 0, 1),
            $details['model_values'],
            array_slice($details['name_values'], 1),
            $details['attribute_values'],
            $details['attribute_set_values'],
            $details['category_values']
        );
        $keywords = $this->normalizer->join($values, $this->lengthResolver->resolve());
        $resultHash = hash('sha256', $keywords);
        if ($preview) {
            return new GenerationResult('preview', $keywords, 'Preview only; no data was changed.', $details);
        }

        if ($keywords === $existingKeywords) {
            $this->stateManager->save(
                (int)$product->getId(),
                'skipped',
                'Generated value is unchanged.',
                $jobId,
                $sourceHash,
                $resultHash,
                $attributeResult->getValues() !== []
            );
            $this->logWriter->write('info', 'unchanged', 'Generated value is unchanged.', $product, $jobId);
            return new GenerationResult('skipped', $keywords, 'Generated value is unchanged.', $details);
        }

        $product->setStoreId(0);
        $product->setData('keywords', $keywords);
        $this->productResource->saveAttribute($product, 'keywords');
        $reason = $attributeResult->getEligibleCodes() === []
            ? 'Generated without product attribute values; no eligible filterable attributes exist in the Attribute Set.'
            : 'Keywords generated successfully.';
        $this->stateManager->save(
            (int)$product->getId(),
            'generated',
            $reason,
            $jobId,
            $sourceHash,
            $resultHash,
            $attributeResult->getValues() !== []
        );
        $this->logWriter->write('info', 'generated', $reason, $product, $jobId, $existingKeywords, $keywords, $details);

        return new GenerationResult('generated', $keywords, $reason, $details);
    }

    private function getSkipReason(
        ?ProductState $state,
        string $existingKeywords,
        string $sourceHash,
        bool $force
    ): string {
        if ($state && (string)$state->getData('status') === 'manually_protected') {
            return 'Product is manually protected.';
        }
        if ($force) {
            return '';
        }
        $mode = $this->config->getGenerationMode();
        if ($mode === 'generate_once' && $state && (string)$state->getData('result_hash') !== '') {
            return 'Product was already generated by the module.';
        }
        if ($existingKeywords !== '' && (!$state || (string)$state->getData('result_hash') === '')) {
            return 'Keywords field already contains a manual value.';
        }
        if ($mode === 'empty_only' && $existingKeywords !== '') {
            return 'Keywords field is not empty.';
        }
        if ($mode === 'source_changes'
            && $state
            && (string)$state->getData('source_hash') === $sourceHash
            && (string)$state->getData('result_hash') !== ''
        ) {
            return 'Source data is unchanged.';
        }

        return '';
    }
}
