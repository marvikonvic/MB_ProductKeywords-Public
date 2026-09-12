<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\Attribute\CollectionFactory;
use MB\ProductKeywords\Model\Data\AttributeValueResult;

class AttributeValueProvider
{
    /** @var array<int, array<int, \Magento\Catalog\Model\ResourceModel\Eav\Attribute>> */
    private array $attributeCache = [];

    public function __construct(
        private readonly CollectionFactory $attributeCollectionFactory,
        private readonly Config $config,
        private readonly KeywordNormalizer $normalizer
    ) {
    }

    public function getModelValues(Product $product): array
    {
        $raw = $product->getData('model');
        if ($raw === null || $raw === '' || $raw === []) {
            return [];
        }

        $attribute = $product->getResource()->getAttribute('model');
        $value = $attribute && $attribute->usesSource()
            ? $attribute->getSource()->getOptionText($raw)
            : $raw;

        $values = [];
        foreach (is_array($value) ? $value : [$value] as $model) {
            $values[] = (string)$model;
            $values[] = preg_replace('/\s+/u', '', (string)$model) ?? (string)$model;
        }

        return $this->normalizer->deduplicate($values);
    }

    public function collect(Product $product): AttributeValueResult
    {
        $excludedCodes = $this->config->getExcludedAttributeCodes();
        $values = [];
        $eligibleCodes = [];
        $excluded = [];
        $missing = [];

        foreach ($this->getAttributes((int)$product->getAttributeSetId()) as $attribute) {
            $code = (string)$attribute->getAttributeCode();
            if (in_array($code, $excludedCodes, true)) {
                $raw = $product->getData($code);
                if ($raw !== null && $raw !== '') {
                    $excluded[$code] = (string)$raw;
                }
                continue;
            }

            $eligibleCodes[] = $code;
            $raw = $product->getData($code);
            if ($raw === null || $raw === '' || $raw === []) {
                $missing[] = $code;
                continue;
            }

            $label = $attribute->usesSource() ? $attribute->getSource()->getOptionText($raw) : $raw;
            $labels = is_array($label) ? $label : [$label];
            foreach ($labels as $item) {
                if ((string)$item !== '') {
                    $values[] = (string)$item;
                }
            }
        }

        return new AttributeValueResult(
            $this->normalizer->deduplicate($values),
            array_values(array_unique($eligibleCodes)),
            $excluded,
            array_values(array_unique($missing))
        );
    }

    /**
     * Get and cache eligible attributes per Attribute Set for the current process.
     *
     * @return array<int, \Magento\Catalog\Model\ResourceModel\Eav\Attribute>
     */
    private function getAttributes(int $attributeSetId): array
    {
        if (isset($this->attributeCache[$attributeSetId])) {
            return $this->attributeCache[$attributeSetId];
        }
        $collection = $this->attributeCollectionFactory->create();
        $collection->setAttributeSetFilter($attributeSetId);
        $collection->addFieldToFilter('is_filterable', 1);
        $this->attributeCache[$attributeSetId] = array_values($collection->getItems());

        return $this->attributeCache[$attributeSetId];
    }
}
