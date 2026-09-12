<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Navigation extends Field
{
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
        $html = '<ul class="mb-product-keywords-navigation">';
        foreach ($links as [$label, $controller, $resource]) {
            if (!$this->_authorization->isAllowed('MB_ProductKeywords::' . $resource)) {
                continue;
            }
            $html .= '<li><a href="' . $this->escapeUrl($this->getUrl(
                'mb_product_keywords/' . $controller . '/index'
            )) . '">' . $this->escapeHtml(__($label)) . '</a></li>';
        }

        return $html . '</ul>';
    }
}
