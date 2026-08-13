<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Ui\DataProvider\Rule;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Magento\Framework\Serialize\SerializerInterface;
use MB\ProductKeywords\Model\ResourceModel\Rule\CollectionFactory;

class FormDataProvider extends AbstractDataProvider
{
    private ?array $loadedData = null;
    public function __construct(string $name, string $primaryFieldName, string $requestFieldName, CollectionFactory $collectionFactory, private readonly SerializerInterface $serializer, array $meta = [], array $data = [])
    {
        $this->collection=$collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }
    public function getData():array
    {
        if ($this->loadedData!==null) {
            return $this->loadedData;

        }$this->loadedData=[];
        foreach ($this->collection->getItems() as $rule) {
            $values=$rule->getData();
            try {
                $targets=$this->serializer->unserialize((string)$values['target_ids']);

            } catch (\InvalidArgumentException) {
                $targets=[];

            }$targetField=(string)$values['rule_type']==='category'?'category_ids':'attribute_set_ids';
            $values[$targetField]=is_array($targets)?$targets:[];
            $this->loadedData[(int)$rule->getId()]=$values;
        }
        return $this->loadedData;
    }
}
