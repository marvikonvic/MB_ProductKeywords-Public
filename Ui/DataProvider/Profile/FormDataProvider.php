<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Ui\DataProvider\Profile;

use Magento\Ui\DataProvider\AbstractDataProvider;
use MB\ProductKeywords\Model\ResourceModel\Profile\CollectionFactory;

class FormDataProvider extends AbstractDataProvider
{
    private ?array $loadedData=null;
    public function __construct(string $name, string $primaryFieldName, string $requestFieldName, CollectionFactory $collectionFactory, array $meta = [], array $data = [])
    {
        $this->collection=$collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }
    public function getData():array
    {
        if ($this->loadedData!==null) {
            return $this->loadedData;

        }$this->loadedData=[];
        foreach ($this->collection->getItems() as $profile) {
            $this->loadedData[(int)$profile->getId()]=$profile->getData();

        }return $this->loadedData;
    }
}
