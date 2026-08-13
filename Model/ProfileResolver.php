<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

use MB\ProductKeywords\Model\ResourceModel\Profile\CollectionFactory;

class ProfileResolver
{
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly Config $config
    ) {
    }

    public function resolve(int $attributeSetId): array
    {
        $profile = $this->collectionFactory->create()
            ->addFieldToFilter('attribute_set_id', $attributeSetId)
            ->addFieldToFilter('is_active', 1)
            ->setPageSize(1)
            ->getFirstItem();

        if (!$profile->getId()) {
            return ['mode' => $this->config->getDefaultReadinessMode(), 'required_codes' => []];
        }

        $codes = preg_split(
            '/[\s,;]+/u',
            (string)$profile->getData('required_attribute_codes'),
            -1,
            PREG_SPLIT_NO_EMPTY
        ) ?: [];

        return ['mode' => (string)$profile->getData('mode'), 'required_codes' => array_values(array_unique($codes))];
    }
}
