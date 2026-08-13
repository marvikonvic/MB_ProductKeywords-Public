<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use Magento\Eav\Model\Config as EavConfig;

class KeywordLengthResolver
{
    public function __construct(private readonly EavConfig $eavConfig)
    {
    }

    public function resolve(): int
    {
        $attribute = $this->eavConfig->getAttribute('catalog_product', 'keywords');
        if (!$attribute || !(int)$attribute->getId()) {
            throw new \RuntimeException('Required product attribute "keywords" does not exist.');
        }

        return (string)$attribute->getBackendType() === 'varchar' ? 255 : 65535;
    }
}
