<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\ViewModel;

use Magento\Cms\Helper\Page as CmsPageHelper;
use Magento\Framework\Escaper;
use Magento\Framework\Serialize\Serializer\JsonHexTag;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Meetanshi\CookieNotice\Model\Config;
use Meetanshi\CookieNotice\Model\Design\Shape;
use Meetanshi\CookieNotice\Model\Message\Sanitizer;
use Meetanshi\CookieNotice\Model\System\Config\Source\Target;

/**
 * Prepares the cookie notice data for the template.
 *
 * The template receives only validated values. Colors, sizes and fonts are never written into
 * `style` attributes. They are passed to the JavaScript component as CSS variables and set through
 * the CSS object model, which also works with a strict Content Security Policy.
 */
class Notice implements ArgumentInterface
{
    public const COOKIE_NAME = 'mcn_consent';
    public const LEGACY_COOKIE_NAME = 'cookienotice';
    public const CONTAINER_SELECTOR = '#m-cookienotice';
    public const COMPONENT = 'Meetanshi_CookieNotice/js/notice';
    public const POLICY_LINK_TOKEN = '{privacy_policy_link}';

    /**
     * @var Config
     */
    private $config;

    /**
     * @var CmsPageHelper
     */
    private $cmsPageHelper;

    /**
     * @var JsonHexTag
     */
    private $serializer;

    /**
     * @var Shape
     */
    private $shape;

    /**
     * @var Sanitizer
     */
    private $sanitizer;

    /**
     * @var Escaper
     */
    private $escaper;

    /**
     * @var UrlInterface
     */
    private $urlBuilder;

    /**
     * @var string|null
     */
    private $policyUrl;

    /**
     * @param Config $config
     * @param CmsPageHelper $cmsPageHelper
     * @param JsonHexTag $serializer
     * @param Shape $shape
     * @param Sanitizer $sanitizer
     * @param Escaper $escaper
     * @param UrlInterface $urlBuilder
     */
    public function __construct(
        Config $config,
        CmsPageHelper $cmsPageHelper,
        JsonHexTag $serializer,
        Shape $shape,
        Sanitizer $sanitizer,
        Escaper $escaper,
        UrlInterface $urlBuilder
    ) {
        $this->config = $config;
        $this->cmsPageHelper = $cmsPageHelper;
        $this->serializer = $serializer;
        $this->shape = $shape;
        $this->sanitizer = $sanitizer;
        $this->escaper = $escaper;
        $this->urlBuilder = $urlBuilder;
    }

    /**
     * Check whether the notice must be rendered.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->config->isEnabled();
    }

    /**
     * Get the CSS classes of the notice.
     *
     * @return string
     */
    public function getContainerClasses(): string
    {
        $layouts = [Config::TYPE_BAR => 'bar', Config::TYPE_BOX => 'card', Config::TYPE_MODAL => 'modal'];
        $classes = [
            'mcn',
            'mcn--' . $layouts[$this->config->getType()],
            'mcn--' . $this->config->getPosition(),
            'mcn--btn-' . $this->config->getButtonStyle(),
            'mcn--anim-' . $this->config->getAnimation()
        ];
        if ($this->config->hasBorder()) {
            $classes[] = 'mcn--border';
        }

        return implode(' ', $classes);
    }

    /**
     * Check whether the notice is a modal dialog that the visitor must answer.
     *
     * @return bool
     */
    public function isModal(): bool
    {
        return $this->config->getType() === Config::TYPE_MODAL;
    }

    /**
     * Get the ARIA role of the notice.
     *
     * @return string
     */
    public function getRole(): string
    {
        return $this->isModal() ? 'dialog' : 'region';
    }

    /**
     * Get the notice title.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->config->getTitle();
    }

    /**
     * Get the notice message.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->config->getMessage();
    }

    /**
     * Get the message as safe HTML, with the privacy policy link in place.
     *
     * The link goes where the {privacy_policy_link} token is. Without the token it is added at the
     * end, unless "Buttons to Show" leaves the link out.
     *
     * @return string
     */
    public function getMessageHtml(): string
    {
        $message = $this->sanitizer->sanitize($this->config->getMessage());
        $link = $this->getPolicyLinkHtml();
        if (strpos($message, self::POLICY_LINK_TOKEN) !== false) {
            return str_replace(self::POLICY_LINK_TOKEN, $link, $message);
        }

        return $this->config->isPolicyLinkEnabled() && $link !== '' ? $message . ' ' . $link : $message;
    }

    /**
     * Check whether the Decline button is shown.
     *
     * @return bool
     */
    public function isDeclineEnabled(): bool
    {
        return $this->config->isDeclineEnabled();
    }

    /**
     * Check whether the floating "Cookie Settings" button is shown.
     *
     * @return bool
     */
    public function hasFloatingSettingsButton(): bool
    {
        return $this->config->getSettingsButton() === Config::SETTINGS_FLOATING;
    }

    /**
     * Get the CSS classes of the floating "Cookie Settings" button.
     *
     * @return string
     */
    public function getSettingsButtonClasses(): string
    {
        return 'mcn-badge mcn-badge--' . $this->config->getSettingsPosition();
    }

    /**
     * Get the accept button label.
     *
     * @return string
     */
    public function getAcceptLabel(): string
    {
        return $this->config->getAcceptLabel();
    }

    /**
     * Get the decline button label.
     *
     * @return string
     */
    public function getDeclineLabel(): string
    {
        return $this->config->getDeclineLabel();
    }

    /**
     * Get the privacy policy button label.
     *
     * @return string
     */
    public function getPolicyLabel(): string
    {
        return $this->config->getPolicyLabel();
    }

    /**
     * Get the label of the button that reopens the notice.
     *
     * @return string
     */
    public function getBadgeLabel(): string
    {
        return $this->config->getSettingsLabel();
    }

    /**
     * Get the privacy policy URL, or an empty string when no page is configured.
     *
     * @return string
     */
    public function getPolicyUrl(): string
    {
        if ($this->policyUrl === null) {
            $identifier = $this->config->getCmsPageIdentifier();
            $this->policyUrl = $identifier === '' ? '' : (string)$this->cmsPageHelper->getPageUrl($identifier);
        }

        return $this->policyUrl;
    }

    /**
     * Get the privacy policy link target.
     *
     * @return string
     */
    public function getPolicyTarget(): string
    {
        return $this->config->getLinkTarget();
    }

    /**
     * Get the rel attribute of the privacy policy link.
     *
     * @return string
     */
    public function getPolicyRel(): string
    {
        return $this->config->getLinkTarget() === Target::NEW_WINDOW ? 'noopener noreferrer' : '';
    }

    /**
     * Get the x-magento-init JSON that starts the JavaScript component (themes with RequireJS).
     *
     * @return string
     */
    public function getInitJson(): string
    {
        return $this->serializer->serialize([
            self::CONTAINER_SELECTOR => [
                self::COMPONENT => $this->getSettings()
            ]
        ]);
    }

    /**
     * Get the settings of the JavaScript component as JSON, for themes without RequireJS (Hyvä).
     *
     * @return string
     */
    public function getSettingsJson(): string
    {
        return $this->serializer->serialize($this->getSettings());
    }

    /**
     * Get the settings that the JavaScript component needs.
     *
     * @return array<string, mixed>
     */
    private function getSettings(): array
    {
        return [
            'cookieName' => self::COOKIE_NAME,
            'legacyCookieName' => self::LEGACY_COOKIE_NAME,
            'behaviour' => $this->config->getBehaviour(),
            'expireDays' => $this->config->getExpireDays(),
            'autoHide' => $this->config->getAutoHideSeconds(),
            'autoAccept' => $this->config->getAutoAcceptSeconds(),
            'acceptOnScroll' => $this->config->isScrollAcceptEnabled(),
            'animation' => $this->config->getAnimation(),
            'variables' => $this->getCssVariables(),
            'allowDecline' => $this->config->isDeclineEnabled(),
            'settingsButton' => $this->config->getSettingsButton(),
            'basePath' => $this->getBasePath(),
            'hiddenPaths' => $this->getHiddenPaths()
        ];
    }

    /**
     * Get the privacy policy link HTML, or an empty string when no page is configured.
     *
     * @return string
     */
    private function getPolicyLinkHtml(): string
    {
        $url = $this->getPolicyUrl();
        if ($url === '') {
            return '';
        }
        $rel = $this->getPolicyRel();

        return '<a class="mcn__link" href="' . $this->escaper->escapeUrl($url) . '"'
            . ' target="' . $this->escaper->escapeHtmlAttr($this->getPolicyTarget()) . '"'
            . ($rel !== '' ? ' rel="' . $this->escaper->escapeHtmlAttr($rel) . '"' : '') . '>'
            . $this->escaper->escapeHtml($this->getPolicyLabel()) . '</a>';
    }

    /**
     * Get the URL path of the store home, without the trailing slash ("" when the store is at the domain root).
     *
     * @return string
     */
    private function getBasePath(): string
    {
        return rtrim($this->getUrlPath($this->urlBuilder->getBaseUrl()), '/');
    }

    /**
     * Get the path of a URL, without scheme, host, query and fragment.
     *
     * @param string $url
     * @return string
     */
    private function getUrlPath(string $url): string
    {
        $path = (string)preg_replace('#^[a-z][a-z0-9+.\-]*://[^/?\#]*#i', '', $url);

        return (string)preg_replace('/[?#].*$/s', '', $path);
    }

    /**
     * Get the path patterns of the pages where the notice does not open by itself.
     *
     * @return string[]
     */
    private function getHiddenPaths(): array
    {
        $paths = $this->config->getHiddenPaths();
        if ($this->config->isHiddenOnPolicyPage() && $this->getPolicyUrl() !== '') {
            $policyPath = $this->getUrlPath($this->getPolicyUrl());
            $basePath = $this->getBasePath();
            if ($basePath !== '' && strpos($policyPath, $basePath) === 0) {
                $policyPath = substr($policyPath, strlen($basePath));
            }
            $paths[] = '/' . ltrim($policyPath, '/');
        }

        return array_values(array_unique($paths));
    }

    /**
     * Get the CSS variables that style the notice.
     *
     * @return array<string, string>
     */
    private function getCssVariables(): array
    {
        $radius = $this->shape->getRadius($this->config->getRadius());

        return [
            '--mcn-bg' => $this->config->getColor(Config::HEADER_BACKGROUND_COLOR),
            '--mcn-text' => $this->config->getColor(Config::HEADER_FONT_COLOR),
            '--mcn-title-color' => $this->config->getColor(Config::MODEL_TITLE_COLOR),
            '--mcn-accept-bg' => $this->config->getColor(Config::ACCEPT_BUTTON_BACKGROUND_COLOR),
            '--mcn-accept-color' => $this->config->getColor(Config::ACCEPT_BUTTON_COLOR),
            '--mcn-decline-bg' => $this->config->getColor(Config::CLOSE_BUTTON_BACKGROUND_COLOR),
            '--mcn-decline-color' => $this->config->getColor(Config::CLOSE_BUTTON_COLOR),
            '--mcn-link' => $this->config->getColor(Config::PRIVACY_POLICY_COLOR),
            '--mcn-border-color' => $this->config->getColor(Config::MODEL_BORDER_COLOR),
            '--mcn-radius' => $radius['notice'],
            '--mcn-btn-radius' => $radius['button'],
            '--mcn-shadow' => $this->shape->getShadow($this->config->getShadow()),
            '--mcn-max-width' => $this->config->getMaxWidth() . 'px',
            '--mcn-align' => $this->config->getTextAlign(),
            '--mcn-font' => $this->config->getFontFamily(),
            '--mcn-title-size' => $this->config->getTitleSize() . 'px',
            '--mcn-message-size' => $this->config->getMessageSize() . 'px'
        ];
    }
}
