<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Navigation extends Field
{
    public function render(AbstractElement $element)
    {
        return '<tr id="row_' . $this->escapeHtmlAttr($element->getHtmlId()) . '">'
            . '<td colspan="4">' . $this->_getElementHtml($element) . '</td></tr>';
    }

    protected function _getElementHtml(AbstractElement $element)
    {
        $links = [
            ['Dashboard', 'dashboard', 'dashboard'],
            ['Rules', 'rule', 'rules_view'],
            ['Readiness Profiles', 'profile', 'profiles_view'],
            ['Jobs', 'job', 'jobs'],
            ['Product Statuses', 'state', 'states'],
            ['Logs', 'log', 'logs'],
            ['Audit Log', 'audit', 'logs'],
        ];
        $html = '<nav class="mb-product-keywords-navigation" aria-label="'
            . $this->escapeHtmlAttr(__('Product Keywords Generator')) . '">';
        foreach ($links as [$label, $controller, $resource]) {
            if (!$this->_authorization->isAllowed('MB_ProductKeywords::' . $resource)) {
                continue;
            }
            $html .= '<a class="mb-product-keywords-navigation__link" href="' . $this->escapeUrl($this->getUrl(
                'mb_product_keywords/' . $controller . '/index'
            )) . '">' . $this->escapeHtml(__($label)) . '</a>';
        }

        return $html . '</nav>';
    }
}
