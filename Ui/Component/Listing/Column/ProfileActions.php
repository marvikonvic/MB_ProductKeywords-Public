<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Ui\Component\Listing\Column;

use Magento\Backend\Model\UrlInterface;
use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Framework\View\Element\UiComponent\ContextInterface;

class ProfileActions extends Column
{
    public function __construct(ContextInterface $context, UiComponentFactory $uiComponentFactory, private readonly UrlInterface $urlBuilder, array $components = [], array $data = [])
    {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }
    public function prepareDataSource(array $dataSource):array
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item['profile_id'])) {
                    $item[$this->getData('name')]['edit']=['href'=>$this->urlBuilder->getUrl('mb_product_keywords/profile/edit', ['profile_id'=>$item['profile_id']]),'label'=>__('Edit')];

                }
            }
        }return $dataSource;
    }
}
