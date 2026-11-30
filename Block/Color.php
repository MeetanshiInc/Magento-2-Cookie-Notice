<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Block;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

/**
 * Color field for the admin configuration: a hex value with a color picker next to it.
 *
 * The picker is added by the Meetanshi_CookieNotice/js/color-field component, which Magento
 * starts from the data-mage-init attribute, so no inline script is needed.
 */
class Color extends Field
{
    private const COMPONENT = '{"Meetanshi_CookieNotice/js/color-field":{}}';

    /**
     * Render the hex field inside a wrapper that starts the color picker component.
     *
     * @param AbstractElement $element
     * @return string
     */
    protected function _getElementHtml(AbstractElement $element)
    {
        $element->setData('maxlength', 9);

        return '<span class="mcn-color-field" data-mage-init="'
            . $this->escapeHtmlAttr(self::COMPONENT) . '">'
            . $element->getElementHtml()
            . '</span>';
    }
}
