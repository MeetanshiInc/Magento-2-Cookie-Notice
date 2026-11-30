<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Meetanshi\CookieNotice\Model\Config;

/**
 * Backward compatibility wrapper that returns the raw configuration values.
 *
 * @deprecated 1.0.9 The values are not validated or typed.
 * @see \Meetanshi\CookieNotice\Model\Config
 * @SuppressWarnings("PHPMD.TooManyPublicMethods")
 */
class Data extends AbstractHelper
{
    /**
     * Configuration path: enable disable.
     */
    public const ENABLE_DISABLE = Config::ENABLE_DISABLE;

    /**
     * Configuration path: type.
     */
    public const TYPE = Config::TYPE;

    /**
     * Configuration path: bar position.
     */
    public const BAR_POSITION = Config::BAR_POSITION;

    /**
     * Configuration path: box position.
     */
    public const BOX_POSITION = Config::BOX_POSITION;

    /**
     * Configuration path: behaviour.
     */
    public const BEHAVIOUR = Config::BEHAVIOUR;

    /**
     * Configuration path: auto hide after.
     */
    public const AUTO_HIDE_AFTER = Config::AUTO_HIDE_AFTER;

    /**
     * Configuration path: auto accept.
     */
    public const AUTO_ACCEPT = Config::AUTO_ACCEPT;

    /**
     * Configuration path: expire.
     */
    public const EXPIRE = Config::EXPIRE;

    /**
     * Configuration path: show.
     */
    public const SHOW = Config::SHOW;

    /**
     * Configuration path: custom message.
     */
    public const CUSTOM_MESSAGE = Config::CUSTOM_MESSAGE;

    /**
     * Configuration path: model title.
     */
    public const MODEL_TITLE = Config::MODEL_TITLE;

    /**
     * Configuration path: custom accept.
     */
    public const CUSTOM_ACCEPT = Config::CUSTOM_ACCEPT;

    /**
     * Configuration path: custom close.
     */
    public const CUSTOM_CLOSE = Config::CUSTOM_CLOSE;

    /**
     * Configuration path: custom more info.
     */
    public const CUSTOM_MORE_INFO = Config::CUSTOM_MORE_INFO;

    /**
     * Configuration path: newtab.
     */
    public const NEWTAB = Config::NEWTAB;

    /**
     * Configuration path: cms page.
     */
    public const CMS_PAGE = Config::CMS_PAGE;

    /**
     * Configuration path: onscroll.
     */
    public const ONSCROLL = Config::ONSCROLL;

    /**
     * Configuration path: font family.
     */
    public const FONT_FAMILY = Config::FONT_FAMILY;

    /**
     * Configuration path: model text align.
     */
    public const MODEL_TEXT_ALIGN = Config::MODEL_TEXT_ALIGN;

    /**
     * Configuration path: model title size.
     */
    public const MODEL_TITLE_SIZE = Config::MODEL_TITLE_SIZE;

    /**
     * Configuration path: model border.
     */
    public const MODEL_BORDER = Config::MODEL_BORDER;

    /**
     * Configuration path: footer top border.
     */
    public const FOOTER_TOP_BORDER = Config::FOOTER_TOP_BORDER;

    /**
     * Configuration path: header bottom border.
     */
    public const HEADER_BOTTOM_BORDER = Config::HEADER_BOTTOM_BORDER;

    /**
     * Configuration path: model border color.
     */
    public const MODEL_BORDER_COLOR = Config::MODEL_BORDER_COLOR;

    /**
     * Configuration path: model message size.
     */
    public const MODEL_MESSAGE_SIZE = Config::MODEL_MESSAGE_SIZE;

    /**
     * Configuration path: header background color.
     */
    public const HEADER_BACKGROUND_COLOR = Config::HEADER_BACKGROUND_COLOR;

    /**
     * Configuration path: header font color.
     */
    public const HEADER_FONT_COLOR = Config::HEADER_FONT_COLOR;

    /**
     * Configuration path: header bottom border color.
     */
    public const HEADER_BOTTOM_BORDER_COLOR = Config::HEADER_BOTTOM_BORDER_COLOR;

    /**
     * Configuration path: footer top border color.
     */
    public const FOOTER_TOP_BORDER_COLOR = Config::FOOTER_TOP_BORDER_COLOR;

    /**
     * Configuration path: accept button background color.
     */
    public const ACCEPT_BUTTON_BACKGROUND_COLOR = Config::ACCEPT_BUTTON_BACKGROUND_COLOR;

    /**
     * Configuration path: close button background color.
     */
    public const CLOSE_BUTTON_BACKGROUND_COLOR = Config::CLOSE_BUTTON_BACKGROUND_COLOR;

    /**
     * Configuration path: policy background color.
     */
    public const POLICY_BACKGROUND_COLOR = Config::POLICY_BACKGROUND_COLOR;

    /**
     * Configuration path: close button color.
     */
    public const CLOSE_BUTTON_COLOR = Config::CLOSE_BUTTON_COLOR;

    /**
     * Configuration path: privacy policy color.
     */
    public const PRIVACY_POLICY_COLOR = Config::PRIVACY_POLICY_COLOR;

    /**
     * Configuration path: accept button color.
     */
    public const ACCEPT_BUTTON_COLOR = Config::ACCEPT_BUTTON_COLOR;

    /**
     * Configuration path: model title color.
     */
    public const MODEL_TITLE_COLOR = Config::MODEL_TITLE_COLOR;

    /**
     * @var Config
     */
    private $config;

    /**
     * @param Context $context
     * @param Config $config
     */
    public function __construct(Context $context, Config $config)
    {
        parent::__construct($context);
        $this->config = $config;
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function enableDisable()
    {
        return $this->config->getRawValue(Config::ENABLE_DISABLE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getType()
    {
        return $this->config->getRawValue(Config::TYPE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getBarPosition()
    {
        return $this->config->getRawValue(Config::BAR_POSITION);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getBoxPosition()
    {
        return $this->config->getRawValue(Config::BOX_POSITION);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getBehaviour()
    {
        return $this->config->getRawValue(Config::BEHAVIOUR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getAutohide()
    {
        return $this->config->getRawValue(Config::AUTO_HIDE_AFTER);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getAutoAccept()
    {
        return $this->config->getRawValue(Config::AUTO_ACCEPT);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getAutoExpire()
    {
        return $this->config->getRawValue(Config::EXPIRE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getShow()
    {
        return $this->config->getRawValue(Config::SHOW);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getCustomMessage()
    {
        return $this->config->getRawValue(Config::CUSTOM_MESSAGE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function modelTitle()
    {
        return $this->config->getRawValue(Config::MODEL_TITLE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getCustomAccept()
    {
        return $this->config->getRawValue(Config::CUSTOM_ACCEPT);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getCustomDecline()
    {
        return $this->config->getRawValue(Config::CUSTOM_CLOSE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function newTab()
    {
        return $this->config->getRawValue(Config::NEWTAB);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function onscroll()
    {
        return $this->config->getRawValue(Config::ONSCROLL);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function getCustomMoreInfo()
    {
        return $this->config->getRawValue(Config::CUSTOM_MORE_INFO);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function cmsPage()
    {
        return $this->config->getRawValue(Config::CMS_PAGE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function headerTextFontFamily()
    {
        return $this->config->getRawValue(Config::FONT_FAMILY);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function modelTextAlign()
    {
        return $this->config->getRawValue(Config::MODEL_TEXT_ALIGN);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function modelTitleFontSize()
    {
        return $this->config->getRawValue(Config::MODEL_TITLE_SIZE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function modelBorder()
    {
        return $this->config->getRawValue(Config::MODEL_BORDER);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function containerTopBorder()
    {
        return $this->config->getRawValue(Config::FOOTER_TOP_BORDER);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function headerBottomBorder()
    {
        return $this->config->getRawValue(Config::HEADER_BOTTOM_BORDER);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function modelBorderColor()
    {
        return $this->config->getRawValue(Config::MODEL_BORDER_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function modelMessageSize()
    {
        return $this->config->getRawValue(Config::MODEL_MESSAGE_SIZE);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function headerBackgroundColor()
    {
        return $this->config->getRawValue(Config::HEADER_BACKGROUND_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function headerFontColor()
    {
        return $this->config->getRawValue(Config::HEADER_FONT_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function headerBottomBorderColor()
    {
        return $this->config->getRawValue(Config::HEADER_BOTTOM_BORDER_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function containerTopBorderColor()
    {
        return $this->config->getRawValue(Config::FOOTER_TOP_BORDER_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function acceptButtonBackgroundColor()
    {
        return $this->config->getRawValue(Config::ACCEPT_BUTTON_BACKGROUND_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function closeButtonBackgroundColor()
    {
        return $this->config->getRawValue(Config::CLOSE_BUTTON_BACKGROUND_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function policyBackgroundColor()
    {
        return $this->config->getRawValue(Config::POLICY_BACKGROUND_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function closeButtonColor()
    {
        return $this->config->getRawValue(Config::CLOSE_BUTTON_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function privacyPolicyColor()
    {
        return $this->config->getRawValue(Config::PRIVACY_POLICY_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function acceptButtonColor()
    {
        return $this->config->getRawValue(Config::ACCEPT_BUTTON_COLOR);
    }

    /**
     * Get the raw value of the setting.
     *
     * @return mixed
     */
    public function modelTitleColor()
    {
        return $this->config->getRawValue(Config::MODEL_TITLE_COLOR);
    }
}
