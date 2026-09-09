<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Framework\Serialize\SerializerInterface;
use MB\ProductKeywords\Model\ResourceModel\Rule\CollectionFactory;

class RuleMatcher
{
    /** @var array<int, \MB\ProductKeywords\Model\Rule>|null */
    private ?array $activeRules = null;

    /** @var array<int, array<int, int>> */
    private array $categoryPathCache = [];

    public function __construct(
        private readonly CollectionFactory $ruleCollectionFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly SerializerInterface $serializer,
        private readonly KeywordNormalizer $normalizer,
        private readonly CategoryKeywordResolver $categoryKeywordResolver
    ) {
    }

    public function match(Product $product): array
    {
        $attributeSetValues = [];
        $categoryValues = [];
        $matchedRuleIds = [];
        $categoryIds = array_map('intval', $product->getCategoryIds());
        $categoryPathIds = $this->getCategoryPathIds($categoryIds);

        foreach ($this->getActiveRules() as $rule) {
            $targets = $this->decodeIds((string)$rule->getData('target_ids'));
            $type = (string)$rule->getData('rule_type');
            $matched = false;
            if ($type === 'attribute_set') {
                $matched = in_array((int)$product->getAttributeSetId(), $targets, true);
            } elseif ($type === 'category') {
                $haystack = (bool)$rule->getData('apply_to_children') ? $categoryPathIds : $categoryIds;
                $matched = array_intersect($targets, $haystack) !== [];
            }
            if (!$matched) {
                continue;
            }

            $matchedRuleIds[] = (int)$rule->getId();
            $values = $this->normalizer->splitCustom((string)$rule->getData('keywords'));
            foreach ($values as &$value) {
                if (str_contains($value, '{category}')) {
                    $value = str_replace('{category}', $this->categoryKeywordResolver->resolve($product), $value);
                }
            }
            unset($value);
            if ($type === 'attribute_set') {
                $attributeSetValues = array_merge($attributeSetValues, $values);
            } else {
                $categoryValues = array_merge($categoryValues, $values);
            }
        }

        return [
            'attribute_set' => $this->normalizer->deduplicate($attributeSetValues),
            'category' => $this->normalizer->deduplicate($categoryValues),
            'rule_ids' => array_values(array_unique($matchedRuleIds)),
        ];
    }

    private function getCategoryPathIds(array $categoryIds): array
    {
        if ($categoryIds === []) {
            return [];
        }
        $result = $categoryIds;
        $missingIds = array_values(array_filter(
            $categoryIds,
            fn (int $categoryId): bool => !isset($this->categoryPathCache[$categoryId])
        ));
        if ($missingIds === []) {
            foreach ($categoryIds as $categoryId) {
                $result = array_merge($result, $this->categoryPathCache[$categoryId]);
            }
            return array_values(array_unique($result));
        }
        $collection = $this->categoryCollectionFactory->create()
            ->addIdFilter($missingIds)
            ->addAttributeToSelect('path');
        foreach ($collection as $category) {
            $categoryId = (int)$category->getId();
            $this->categoryPathCache[$categoryId] = array_map(
                'intval',
                explode('/', (string)$category->getPath())
            );
        }
        foreach ($categoryIds as $categoryId) {
            $result = array_merge($result, $this->categoryPathCache[$categoryId] ?? []);
        }

        return array_values(array_unique($result));
    }

    /**
     * Load active rules once for the current batch process.
     *
     * @return array<int, \MB\ProductKeywords\Model\Rule>
     */
    private function getActiveRules(): array
    {
        if ($this->activeRules !== null) {
            return $this->activeRules;
        }
        $collection = $this->ruleCollectionFactory->create()
            ->addFieldToFilter('is_active', 1)
            ->setOrder('priority', 'ASC')
            ->setOrder('rule_id', 'ASC');
        $this->activeRules = array_values($collection->getItems());

        return $this->activeRules;
    }

    private function decodeIds(string $value): array
    {
        try {
            $decoded = $this->serializer->unserialize($value);
        } catch (\InvalidArgumentException) {
            $decoded = preg_split('/[\s,;]+/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        }
        return array_values(array_unique(array_map('intval', is_array($decoded) ? $decoded : [])));
    }
}
