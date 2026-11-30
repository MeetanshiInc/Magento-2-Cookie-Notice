<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Block\Adminhtml;

use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Serialize\Serializer\JsonHexTag;
use Magento\Framework\View\Helper\SecureHtmlRenderer;
use Meetanshi\CookieNotice\Model\Config;
use Meetanshi\CookieNotice\Model\Design\Presets;
use Meetanshi\CookieNotice\Model\Design\Shape;

/**
 * Live preview of the notice with one-click presets, shown at the top of the Design settings.
 *
 * The preview uses the storefront stylesheet and is updated by the Meetanshi_CookieNotice/js/preview
 * component while the admin changes the settings. Nothing is saved until "Save Config" is clicked.
 */
class Preview extends Field
{
    private const TEMPLATE = 'Meetanshi_CookieNotice::preview.phtml';

    /**
     * Form field ids that the preview reads, by logical key.
     */
    private const FIELD_IDS = [
        'type' => 'cookienotice_general_type',
        'barPosition' => 'cookienotice_general_bar_position',
        'boxPosition' => 'cookienotice_general_box_position',
        'show' => 'cookienotice_content_show',
        'visible' => 'cookienotice_buttons_visible',
        'title' => 'cookienotice_content_model_title',
        'message' => 'cookienotice_content_custom_message',
        'acceptText' => 'cookienotice_buttons_accept_text',
        'declineText' => 'cookienotice_buttons_decline_text',
        'policyText' => 'cookienotice_buttons_policy_text',
        'buttonStyle' => 'cookienotice_buttons_button_style',
        'acceptBg' => 'cookienotice_buttons_accept_bg',
        'acceptColor' => 'cookienotice_buttons_accept_color',
        'declineBg' => 'cookienotice_buttons_decline_bg',
        'declineColor' => 'cookienotice_buttons_decline_color',
        'link' => 'cookienotice_buttons_link_color',
        'font' => 'cookienotice_popup_style_font_family',
        'align' => 'cookienotice_popup_style_model_text_align',
        'titleSize' => 'cookienotice_popup_style_model_title_size',
        'messageSize' => 'cookienotice_popup_style_model_message_size',
        'radius' => 'cookienotice_popup_style_radius',
        'shadow' => 'cookienotice_popup_style_shadow',
        'maxWidth' => 'cookienotice_popup_style_max_width',
        'bg' => 'cookienotice_popup_style_header_background_color',
        'text' => 'cookienotice_popup_style_header_font_color',
        'titleColor' => 'cookienotice_popup_style_model_title_color',
        'border' => 'cookienotice_popup_style_model_border',
        'borderColor' => 'cookienotice_popup_style_container_border_color'
    ];

    /**
     * @var Config
     */
    private $config;

    /**
     * @var Presets
     */
    private $presets;

    /**
     * @var Shape
     */
    private $shape;

    /**
     * @var JsonHexTag
     */
    private $serializer;

    /**
     * @param Context $context
     * @param Config $config
     * @param Presets $presets
     * @param Shape $shape
     * @param JsonHexTag $serializer
     * @param mixed[] $data
     * @param SecureHtmlRenderer|null $secureRenderer
     */
    public function __construct(
        Context $context,
        Config $config,
        Presets $presets,
        Shape $shape,
        JsonHexTag $serializer,
        array $data = [],
        ?SecureHtmlRenderer $secureRenderer = null
    ) {
        parent::__construct($context, $data, $secureRenderer);
        $this->config = $config;
        $this->presets = $presets;
        $this->shape = $shape;
        $this->serializer = $serializer;
    }

    /**
     * Render the preview as one full-width row of the configuration form.
     *
     * @param AbstractElement $element
     * @return string
     */
    public function render(AbstractElement $element)
    {
        $this->setTemplate(self::TEMPLATE);

        return '<tr id="row_' . $this->escapeHtmlAttr($element->getHtmlId()) . '">'
            . '<td colspan="4" class="mcn-preview-cell">' . $this->toHtml() . '</td></tr>';
    }

    /**
     * Get the preset buttons: code => label.
     *
     * @return array<string, string>
     */
    public function getPresetLabels(): array
    {
        $labels = [];
        foreach ($this->presets->getAll() as $code => $preset) {
            $labels[$code] = $preset['label'];
        }

        return $labels;
    }

    /**
     * Get the default texts shown when the "Default message" notice type is selected.
     *
     * @return array<string, string>
     */
    public function getDefaultTexts(): array
    {
        return $this->config->getDefaultTexts();
    }

    /**
     * Get the data-mage-init value that starts the preview component.
     *
     * @return string
     */
    public function getComponentInit(): string
    {
        return $this->serializer->serialize([
            'Meetanshi_CookieNotice/js/preview' => [
                'ids' => self::FIELD_IDS,
                'defaults' => Presets::DARK,
                'texts' => $this->config->getDefaultTexts(),
                'presets' => $this->presets->getAll(),
                'shapes' => $this->shape->getMaps(),
                'systemFont' => Config::SYSTEM_FONT_STACK,
                'labels' => [
                    'text' => (string)__('Text on the background'),
                    'title' => (string)__('Title on the background'),
                    'link' => (string)__('Privacy policy link on the background'),
                    'accept' => (string)__('Accept button text'),
                    'decline' => (string)__('Decline button text'),
                    'acceptOutline' => (string)__('Accept button on the background'),
                    'ok' => (string)__('All text is easy to read (WCAG AA contrast).'),
                    'low' => (string)__('Low contrast: %1 is %2:1, it should be at least 4.5:1.')
                ]
            ]
        ]);
    }
}
