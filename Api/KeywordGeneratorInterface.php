<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Api;

use Magento\Catalog\Model\Product;
use MB\ProductKeywords\Model\Data\GenerationResult;

interface KeywordGeneratorInterface
{
    public function preview(Product $product): GenerationResult;

    public function generate(Product $product, int $jobId = 0, bool $force = false): GenerationResult;
}
