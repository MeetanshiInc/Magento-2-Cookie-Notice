<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Meetanshi\CookieNotice\Model\Design\Shape;
use Meetanshi\CookieNotice\Model\System\Config\Source\Bar\BarPosition;
use Meetanshi\CookieNotice\Model\System\Config\Source\Box\BoxPosition;
use Meetanshi\CookieNotice\Model\System\Config\Source\Target;

/**
 * Typed, validated access to the Cookie Notice configuration.
 *
 * Every value is checked against a whitelist or range before it is returned, so
 * callers never receive an unexpected value, even if the database was edited by hand.
 *
 * @SuppressWarnings("PHPMD.TooManyPublicMethods")
 * @SuppressWarnings("PHPMD.ExcessiveClassComplexity")
 */
class Config
{
    /**
     * Configuration path: enable disable.
     */
    public const ENABLE_DISABLE = 'cookienotice/general/enabledisable';

    /**
     * Configuration path: type.
     */
    public const TYPE = 'cookienotice/general/type';

    /**
     * Configuration path: bar position.
     */
    public const BAR_POSITION = 'cookienotice/general/bar_position';

    /**
     * Configuration path: box position.
     */
    public const BOX_POSITION = 'cookienotice/general/box_position';

    /**
     * Configuration path: behaviour.
     */
    public const BEHAVIOUR = 'cookienotice/general/behaviour';

    /**
     * Configuration path: auto hide after.
     */
    public const AUTO_HIDE_AFTER = 'cookienotice/general/auto_hide_after';

    /**
     * Configuration path: auto accept.
     */
    public const AUTO_ACCEPT = 'cookienotice/general/auto_accept';

    /**
     * Configuration path: expire.
     */
    public const EXPIRE = 'cookienotice/general/expire';

    /**
     * Configuration path: onscroll.
     */
    public const ONSCROLL = 'cookienotice/general/onscroll';

    /**
     * Configuration path: show.
     */
    public const SHOW = 'cookienotice/content/show';

    /**
     * Configuration path: custom message.
     */
    public const CUSTOM_MESSAGE = 'cookienotice/content/custom_message';

    /**
     * Configuration path: model title.
     */
    public const MODEL_TITLE = 'cookienotice/content/model_title';

    /**
     * Configuration path: custom accept.
     */
    public const CUSTOM_ACCEPT = 'cookienotice/content/custom_accept';

    /**
     * Configuration path: custom close.
     */
    public const CUSTOM_CLOSE = 'cookienotice/content/custom_close';

    /**
     * Configuration path: custom more info.
     */
    public const CUSTOM_MORE_INFO = 'cookienotice/content/custom_more_info';

    /**
     * Configuration path: newtab.
     */
    public const NEWTAB = 'cookienotice/content/newtab';

    /**
     * Configuration path: cms page.
     */
    public const CMS_PAGE = 'cookienotice/content/cms_page';

    /**
     * Configuration path: font family.
     */
    public const FONT_FAMILY = 'cookienotice/popup_style/font_family';

    /**
     * Configuration path: model text align.
     */
    public const MODEL_TEXT_ALIGN = 'cookienotice/popup_style/model_text_align';

    /**
     * Configuration path: model title size.
     */
    public const MODEL_TITLE_SIZE = 'cookienotice/popup_style/model_title_size';

    /**
     * Configuration path: model border.
     */
    public const MODEL_BORDER = 'cookienotice/popup_style/model_border';

    /**
     * Configuration path: footer top border.
     */
    public const FOOTER_TOP_BORDER = 'cookienotice/popup_style/continer_top_border';

    /**
     * Configuration path: header bottom border.
     */
    public const HEADER_BOTTOM_BORDER = 'cookienotice/popup_style/container_bottom_border';

    /**
     * Configuration path: model border color.
     */
    public const MODEL_BORDER_COLOR = 'cookienotice/popup_style/container_border_color';

    /**
     * Configuration path: model message size.
     */
    public const MODEL_MESSAGE_SIZE = 'cookienotice/popup_style/model_message_size';

    /**
     * Configuration path: header background color.
     */
    public const HEADER_BACKGROUND_COLOR = 'cookienotice/popup_style/header_background_color';

    /**
     * Configuration path: header font color.
     */
    public const HEADER_FONT_COLOR = 'cookienotice/popup_style/header_font_color';

    /**
     * Configuration path: header bottom border color.
     */
    public const HEADER_BOTTOM_BORDER_COLOR = 'cookienotice/popup_style/header_bottom_border_color';

    /**
     * Configuration path: footer top border color.
     */
    public const FOOTER_TOP_BORDER_COLOR = 'cookienotice/popup_style/footer_top_border_color';

    /**
     * Configuration path: accept button background color.
     */
    public const ACCEPT_BUTTON_BACKGROUND_COLOR = 'cookienotice/popup_style/accept_button_background_color';

    /**
     * Configuration path: close button background color.
     */
    public const CLOSE_BUTTON_BACKGROUND_COLOR = 'cookienotice/popup_style/close_button_background_color';

    /**
     * Configuration path: policy background color.
     */
    public const POLICY_BACKGROUND_COLOR = 'cookienotice/popup_style/policy_button_background_color';

    /**
     * Configuration path: close button color.
     */
    public const CLOSE_BUTTON_COLOR = 'cookienotice/popup_style/close_button_color';

    /**
     * Configuration path: privacy policy color.
     */
    public const PRIVACY_POLICY_COLOR = 'cookienotice/popup_style/privace_policy_color';

    /**
     * Configuration path: accept button color.
     */
    public const ACCEPT_BUTTON_COLOR = 'cookienotice/popup_style/accept_button_color';

    /**
     * Configuration path: model title color.
     */
    public const MODEL_TITLE_COLOR = 'cookienotice/popup_style/model_title_color';

    /**
     * Configuration path: corner style.
     */
    public const RADIUS = 'cookienotice/popup_style/radius';

    /**
     * Configuration path: shadow style.
     */
    public const SHADOW = 'cookienotice/popup_style/shadow';

    /**
     * Configuration path: button style.
     */
    public const BUTTON_STYLE = 'cookienotice/popup_style/button_style';

    /**
     * Configuration path: opening animation.
     */
    public const ANIMATION = 'cookienotice/popup_style/animation';

    /**
     * Configuration path: width of the floating card and the modal.
     */
    public const MAX_WIDTH = 'cookienotice/popup_style/max_width';

    /**
     * Configuration path: which buttons the notice shows.
     */
    public const VISIBLE_BUTTONS = 'cookienotice/buttons/visible';

    /**
     * Configuration path: how visitors reopen the notice.
     */
    public const SETTINGS_BUTTON = 'cookienotice/buttons/settings_button';

    /**
     * Configuration path: corner of the floating "Cookie Settings" button.
     */
    public const SETTINGS_POSITION = 'cookienotice/buttons/settings_position';

    /**
     * Configuration path: text of the "Cookie Settings" button.
     */
    public const SETTINGS_TEXT = 'cookienotice/buttons/settings_text';

    /**
     * Configuration path: hide the notice on the checkout pages.
     */
    public const HIDE_CHECKOUT = 'cookienotice/general/hide_checkout';

    /**
     * Configuration path: hide the notice on the privacy policy page.
     */
    public const HIDE_POLICY_PAGE = 'cookienotice/general/hide_policy_page';

    /**
     * Configuration path: other pages where the notice is hidden (one path per line).
     */
    public const HIDE_PATHS = 'cookienotice/general/hide_paths';

    public const BUTTONS_ACCEPT = 'accept';
    public const BUTTONS_ACCEPT_DECLINE = 'accept_decline';
    public const BUTTONS_ALL = 'accept_decline_policy';

    public const SETTINGS_FLOATING = 'floating';
    public const SETTINGS_LINKS = 'links';
    public const SETTINGS_NONE = 'none';

    /**
     * URL paths of the checkout pages (the cart page is not included).
     */
    public const CHECKOUT_PATHS = ['/checkout', '/checkout/index/*', '/checkout/onepage/*', '/multishipping/*'];

    /**
     * Notice types.
     */
    public const TYPE_BAR = 'v-bar';
    public const TYPE_BOX = 'v-box';
    public const TYPE_MODAL = 'v-modal';

    /**
     * Default colors, used when a stored value is missing or not a valid hex color.
     */
    private const DEFAULT_COLORS = [
        self::HEADER_BACKGROUND_COLOR => '#111827',
        self::HEADER_FONT_COLOR => '#d1d5db',
        self::MODEL_TITLE_COLOR => '#ffffff',
        self::ACCEPT_BUTTON_BACKGROUND_COLOR => '#ffffff',
        self::ACCEPT_BUTTON_COLOR => '#111827',
        self::CLOSE_BUTTON_BACKGROUND_COLOR => '#374151',
        self::CLOSE_BUTTON_COLOR => '#ffffff',
        self::PRIVACY_POLICY_COLOR => '#93c5fd',
        self::MODEL_BORDER_COLOR => '#374151',
        self::POLICY_BACKGROUND_COLOR => '#0a89da',
        self::HEADER_BOTTOM_BORDER_COLOR => '#ff952b',
        self::FOOTER_TOP_BORDER_COLOR => '#ffff00'
    ];

    private const BOX_POSITIONS = [
        BoxPosition::TOPLEFT,
        BoxPosition::TOPRIGHT,
        BoxPosition::BOTTOMLEFT,
        BoxPosition::BOTTOMRIGHT,
        BoxPosition::CENTER
    ];

    private const BAR_POSITIONS = [BarPosition::TOP, BarPosition::BOTTOM];

    private const BEHAVIOURS = [365, 1, 0];

    public const SYSTEM_FONT_STACK = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, '
        . '"Helvetica Neue", Arial, sans-serif';

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Get a raw configuration value for the current store.
     *
     * @param string $path
     * @return mixed
     */
    public function getRawValue(string $path)
    {
        return $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE);
    }

    /**
     * Check whether the notice is enabled.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->isFlagSet(self::ENABLE_DISABLE);
    }

    /**
     * Get the notice type: bar or box.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->getEnum(self::TYPE, [self::TYPE_BAR, self::TYPE_BOX, self::TYPE_MODAL], self::TYPE_BAR);
    }

    /**
     * Get the position for the selected layout.
     *
     * Top or bottom for the bar, a corner or center for the card, and always center for the modal.
     *
     * @return string
     */
    public function getPosition(): string
    {
        $type = $this->getType();
        if ($type === self::TYPE_MODAL) {
            return 'center';
        }
        $position = $type === self::TYPE_BOX
            ? $this->getEnum(self::BOX_POSITION, self::BOX_POSITIONS, BoxPosition::BOTTOMRIGHT)
            : $this->getEnum(self::BAR_POSITION, self::BAR_POSITIONS, BarPosition::BOTTOM);

        return substr($position, 2);
    }

    /**
     * Get how long a closed notice stays hidden: 365 days, 1 (the rest of the day) or 0 (the session).
     *
     * @return int
     */
    public function getBehaviour(): int
    {
        $value = $this->getString(self::BEHAVIOUR);

        return in_array($value, array_map('strval', self::BEHAVIOURS), true) ? (int)$value : 365;
    }

    /**
     * Get the number of seconds after which the notice hides itself. Zero disables it.
     *
     * @return int
     */
    public function getAutoHideSeconds(): int
    {
        return $this->getInt(self::AUTO_HIDE_AFTER, 0, 0, 3600);
    }

    /**
     * Get the number of seconds after which cookies are accepted automatically. Zero disables it.
     *
     * @return int
     */
    public function getAutoAcceptSeconds(): int
    {
        return $this->getInt(self::AUTO_ACCEPT, 0, 0, 3600);
    }

    /**
     * Get the number of days an accepted notice is remembered.
     *
     * @return int
     */
    public function getExpireDays(): int
    {
        return $this->getInt(self::EXPIRE, 1, 1, 3650);
    }

    /**
     * Check whether scrolling accepts the notice.
     *
     * @return bool
     */
    public function isScrollAcceptEnabled(): bool
    {
        return $this->isFlagSet(self::ONSCROLL);
    }

    /**
     * Get the translated texts used by the "Default message" notice type.
     *
     * @return array{title: string, message: string, acceptText: string, declineText: string, policyText: string,
     *     settingsText: string, gotItText: string}
     */
    public function getDefaultTexts(): array
    {
        return [
            'title' => (string)__('Cookies and Privacy'),
            'message' => (string)__('We use cookies to give you the best experience on our website.'),
            'acceptText' => (string)__('Accept'),
            'declineText' => (string)__('Decline'),
            'policyText' => (string)__('Privacy Policy'),
            'settingsText' => (string)__('Cookie Settings'),
            'gotItText' => (string)__('Got it')
        ];
    }

    /**
     * Get the notice title.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->getText(self::MODEL_TITLE, $this->getDefaultTexts()['title']);
    }

    /**
     * Get the notice message.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->getText(self::CUSTOM_MESSAGE, $this->getDefaultTexts()['message']);
    }

    /**
     * Get the accept button label.
     *
     * @return string
     */
    public function getAcceptLabel(): string
    {
        $texts = $this->getDefaultTexts();

        return $this->getText(
            self::CUSTOM_ACCEPT,
            $this->isDeclineEnabled() ? $texts['acceptText'] : $texts['gotItText']
        );
    }

    /**
     * Get the decline button label.
     *
     * @return string
     */
    public function getDeclineLabel(): string
    {
        return $this->getText(self::CUSTOM_CLOSE, $this->getDefaultTexts()['declineText']);
    }

    /**
     * Get the privacy policy button label.
     *
     * @return string
     */
    public function getPolicyLabel(): string
    {
        return $this->getText(self::CUSTOM_MORE_INFO, $this->getDefaultTexts()['policyText']);
    }

    /**
     * Get the label of the "Cookie Settings" button.
     *
     * @return string
     */
    public function getSettingsLabel(): string
    {
        return $this->getText(self::SETTINGS_TEXT, $this->getDefaultTexts()['settingsText']);
    }

    /**
     * Get which buttons the notice shows.
     *
     * @return string
     */
    public function getVisibleButtons(): string
    {
        return $this->getEnum(
            self::VISIBLE_BUTTONS,
            [self::BUTTONS_ACCEPT, self::BUTTONS_ACCEPT_DECLINE, self::BUTTONS_ALL],
            self::BUTTONS_ALL
        );
    }

    /**
     * Check whether the Decline button is shown.
     *
     * @return bool
     */
    public function isDeclineEnabled(): bool
    {
        return $this->getVisibleButtons() !== self::BUTTONS_ACCEPT;
    }

    /**
     * Check whether the privacy policy link is added after the message.
     *
     * @return bool
     */
    public function isPolicyLinkEnabled(): bool
    {
        return $this->getVisibleButtons() === self::BUTTONS_ALL;
    }

    /**
     * Get how visitors reopen the notice: a floating button, links in the store content, or not at all.
     *
     * @return string
     */
    public function getSettingsButton(): string
    {
        return $this->getEnum(
            self::SETTINGS_BUTTON,
            [self::SETTINGS_FLOATING, self::SETTINGS_LINKS, self::SETTINGS_NONE],
            self::SETTINGS_FLOATING
        );
    }

    /**
     * Get the corner of the floating "Cookie Settings" button.
     *
     * @return string
     */
    public function getSettingsPosition(): string
    {
        return $this->getEnum(self::SETTINGS_POSITION, ['bottom-left', 'bottom-right'], 'bottom-left');
    }

    /**
     * Check whether the notice is hidden on the privacy policy page.
     *
     * @return bool
     */
    public function isHiddenOnPolicyPage(): bool
    {
        return $this->isFlagSet(self::HIDE_POLICY_PAGE);
    }

    /**
     * Get the URL path patterns of the pages where the notice does not open by itself.
     *
     * Invalid lines are left out, even if they were written to the database directly.
     *
     * @return string[]
     */
    public function getHiddenPaths(): array
    {
        $paths = $this->isFlagSet(self::HIDE_CHECKOUT) ? self::CHECKOUT_PATHS : [];
        foreach (preg_split('/\R/', $this->getString(self::HIDE_PATHS)) ?: [] as $line) {
            $line = trim($line);
            if (preg_match(PathPattern::REGEX, $line) === 1) {
                $paths[] = $line;
            }
        }

        return array_values(array_unique($paths));
    }

    /**
     * Get the identifier of the CMS page used as the privacy policy.
     *
     * @return string
     */
    public function getCmsPageIdentifier(): string
    {
        $identifier = $this->getString(self::CMS_PAGE);

        return preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_\-\/\.]*$/', $identifier) === 1 ? $identifier : '';
    }

    /**
     * Get the privacy policy link target.
     *
     * @return string
     */
    public function getLinkTarget(): string
    {
        return $this->getEnum(self::NEWTAB, [Target::SAME_WINDOW, Target::NEW_WINDOW], Target::SAME_WINDOW);
    }

    /**
     * Get the CSS font-family value.
     *
     * Fonts are never downloaded from a third party. Old settings that named a web font fall back
     * to the theme font.
     *
     * @return string
     */
    public function getFontFamily(): string
    {
        return $this->getString(self::FONT_FAMILY) === 'system' ? self::SYSTEM_FONT_STACK : 'inherit';
    }

    /**
     * Get the text alignment.
     *
     * @return string
     */
    public function getTextAlign(): string
    {
        return $this->getEnum(self::MODEL_TEXT_ALIGN, ['left', 'center', 'right'], 'left');
    }

    /**
     * Get the title font size in pixels.
     *
     * @return int
     */
    public function getTitleSize(): int
    {
        return $this->getFontSize(self::MODEL_TITLE_SIZE);
    }

    /**
     * Get the message font size in pixels.
     *
     * @return int
     */
    public function getMessageSize(): int
    {
        $size = $this->getString(self::MODEL_MESSAGE_SIZE);

        return in_array($size, ['14', '16', '18'], true) ? (int)$size : 14;
    }

    /**
     * Check whether the container has a border.
     *
     * @return bool
     */
    public function hasBorder(): bool
    {
        return $this->isFlagSet(self::MODEL_BORDER);
    }

    /**
     * Get the corner style.
     *
     * @return string
     */
    public function getRadius(): string
    {
        return $this->getEnum(
            self::RADIUS,
            [Shape::RADIUS_SQUARE, Shape::RADIUS_ROUNDED, Shape::RADIUS_PILL],
            Shape::RADIUS_ROUNDED
        );
    }

    /**
     * Get the shadow style.
     *
     * @return string
     */
    public function getShadow(): string
    {
        return $this->getEnum(
            self::SHADOW,
            [Shape::SHADOW_NONE, Shape::SHADOW_SOFT, Shape::SHADOW_STRONG],
            Shape::SHADOW_STRONG
        );
    }

    /**
     * Get the button style.
     *
     * @return string
     */
    public function getButtonStyle(): string
    {
        return $this->getEnum(
            self::BUTTON_STYLE,
            [Shape::BUTTON_FILLED, Shape::BUTTON_OUTLINE, Shape::BUTTON_TEXT],
            Shape::BUTTON_FILLED
        );
    }

    /**
     * Get the opening animation.
     *
     * @return string
     */
    public function getAnimation(): string
    {
        return $this->getEnum(
            self::ANIMATION,
            [Shape::ANIMATION_NONE, Shape::ANIMATION_FADE, Shape::ANIMATION_SLIDE],
            Shape::ANIMATION_SLIDE
        );
    }

    /**
     * Get the width of the floating card and the modal, in pixels.
     *
     * @return int
     */
    public function getMaxWidth(): int
    {
        return (int)$this->getEnum(self::MAX_WIDTH, Shape::WIDTHS, '480');
    }

    /**
     * Get a color setting. Only valid hex colors are returned.
     *
     * @param string $path One of the color configuration path constants.
     * @return string
     */
    public function getColor(string $path): string
    {
        $value = $this->getString($path);
        if (preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) === 1) {
            return $value;
        }

        return self::DEFAULT_COLORS[$path] ?? '#000000';
    }

    /**
     * Get a configuration value as a trimmed string.
     *
     * @param string $path
     * @return string
     */
    private function getString(string $path): string
    {
        $value = $this->getRawValue($path);

        return is_scalar($value) ? trim((string)$value) : '';
    }

    /**
     * Get a configuration flag.
     *
     * @param string $path
     * @return bool
     */
    private function isFlagSet(string $path): bool
    {
        return $this->scopeConfig->isSetFlag($path, ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get a whole number inside a range, or the default if the stored value is not valid.
     *
     * @param string $path
     * @param int $default
     * @param int $min
     * @param int $max
     * @return int
     */
    private function getInt(string $path, int $default, int $min, int $max): int
    {
        $value = $this->getString($path);
        if (preg_match('/^\d+$/', $value) !== 1) {
            return $default;
        }

        return max($min, min($max, (int)$value));
    }

    /**
     * Get a value that must be one of the allowed values.
     *
     * @param string $path
     * @param string[] $allowed
     * @param string $default
     * @return string
     */
    private function getEnum(string $path, array $allowed, string $default): string
    {
        $value = $this->getString($path);

        return in_array($value, $allowed, true) ? $value : $default;
    }

    /**
     * Get a font size in pixels from the allowed sizes.
     *
     * @param string $path
     * @return int
     */
    private function getFontSize(string $path): int
    {
        $value = $this->getString($path);

        return in_array($value, ['14', '16', '18'], true) ? (int)$value : 16;
    }

    /**
     * Get text that is used only when the custom message type is selected and the field is filled.
     *
     * @param string $path
     * @param string $default
     * @return string
     */
    private function getText(string $path, string $default): string
    {
        if ($this->getString(self::SHOW) !== 'custom') {
            return $default;
        }
        $value = $this->getString($path);

        return $value !== '' ? $value : $default;
    }
}
