<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;

class CategoryKeywordResolver
{
    private ?array $categories = null;

    public function __construct(private readonly CollectionFactory $collectionFactory)
    {
    }

    public function resolve(Product $product): string
    {
        $ids = array_unique(array_map('intval', $product->getCategoryIds()));
        if ($ids === []) {
            return '';
        }
        if ($this->categories === null) {
            $this->categories = [];
            // Keywords are global: use category names from the default scope.
            $collection = $this->collectionFactory->create()->setStoreId(0)
                ->addAttributeToSelect(['name', 'path', 'position', 'level']);
            foreach ($collection as $category) {
                $this->categories[(int)$category->getId()] = [
                    'name' => trim((string)$category->getName()),
                    'path' => array_map('intval', explode('/', (string)$category->getPath())),
                    'position' => (int)$category->getPosition(),
                    'level' => (int)$category->getLevel(),
                ];
            }
        }
        $candidates = [];
        $ancestors = [];
        foreach ($ids as $id) {
            if (!isset($this->categories[$id]) || $this->categories[$id]['level'] < 2) {
                continue;
            }
            $candidates[$id] = $this->categories[$id];
            foreach (array_slice($this->categories[$id]['path'], 0, -1) as $ancestor) {
                $ancestors[$ancestor] = true;
            }
        }
        // Keep the deepest assigned category in each branch, not its assigned parents.
        $candidates = array_diff_key($candidates, $ancestors);
        uasort($candidates, function (array $left, array $right): int {
            foreach ($left['path'] as $index => $id) {
                $other = $right['path'][$index] ?? null;
                if ($id === $other) {
                    continue;
                }
                if ($other === null) {
                    return 1;
                }
                return (($this->categories[$id]['position'] ?? 0)
                    <=> ($this->categories[$other]['position'] ?? 0)) ?: ($id <=> $other);
            }
            return count($left['path']) <=> count($right['path']);
        });
        $first = reset($candidates);
        return $first === false ? '' : $first['name'];
    }
}
