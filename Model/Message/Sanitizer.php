<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Message;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use Magento\Framework\Escaper;

/**
 * Turns the admin's notice message into safe HTML.
 *
 * Only <a>, <strong>, <em> and <br> are kept. Links keep only a safe href (http, https, mailto or a
 * relative URL) and an optional target="_blank", which always gets rel="noopener noreferrer".
 * Every other tag is removed (its text is kept), and script-like elements are removed with their
 * content. The output is built from scratch, so no attribute or markup from the input is copied.
 */
class Sanitizer
{
    private const ALLOWED_TAGS = ['a', 'strong', 'em', 'br'];

    private const REMOVE_WITH_CONTENT = [
        'script', 'style', 'iframe', 'object', 'embed', 'template', 'svg', 'math', 'noscript',
        'textarea', 'select', 'option', 'title', 'head', 'form', 'button', 'input', 'img', 'video', 'audio'
    ];

    private const SAFE_SCHEMES = ['http', 'https', 'mailto'];

    /**
     * @var Escaper
     */
    private $escaper;

    /**
     * @param Escaper $escaper
     */
    public function __construct(Escaper $escaper)
    {
        $this->escaper = $escaper;
    }

    /**
     * Sanitize a message.
     *
     * @param string $html
     * @return string
     */
    public function sanitize(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }
        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<?xml encoding="UTF-8"?><div>' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        // The whole document is rendered, not only the wrapper, so a stray "</div>" in the message
        // cannot cut text off. The wrapper itself is not an allowed tag, so only its content is kept.
        return trim($this->renderChildren($document));
    }

    /**
     * Render the children of a node.
     *
     * @param DOMNode $node
     * @return string
     */
    private function renderChildren(DOMNode $node): string
    {
        $html = '';
        foreach ($node->childNodes as $child) {
            $html .= $this->renderNode($child);
        }

        return $html;
    }

    /**
     * Render one node.
     *
     * @param DOMNode $node
     * @return string
     */
    private function renderNode(DOMNode $node): string
    {
        if ($node instanceof DOMText) {
            return $this->escape((string)$node->nodeValue);
        }
        if (!$node instanceof DOMElement) {
            return '';
        }
        $tag = strtolower($node->tagName);
        if (in_array($tag, self::REMOVE_WITH_CONTENT, true)) {
            return '';
        }
        if (!in_array($tag, self::ALLOWED_TAGS, true)) {
            return $this->renderChildren($node);
        }
        if ($tag === 'br') {
            return '<br>';
        }
        if ($tag === 'a') {
            return $this->renderLink($node);
        }

        return '<' . $tag . '>' . $this->renderChildren($node) . '</' . $tag . '>';
    }

    /**
     * Render a link with a safe URL, or only its text when the URL is not safe.
     *
     * @param DOMElement $link
     * @return string
     */
    private function renderLink(DOMElement $link): string
    {
        $content = $this->renderChildren($link);
        $href = $this->getSafeUrl($link->getAttribute('href'));
        if ($href === '') {
            return $content;
        }
        $attributes = ' class="mcn__link" href="' . $this->escape($href) . '"';
        if (strtolower(trim($link->getAttribute('target'))) === '_blank') {
            $attributes .= ' target="_blank" rel="noopener noreferrer"';
        }

        return '<a' . $attributes . '>' . $content . '</a>';
    }

    /**
     * Get the URL when it is http, https, mailto or relative. Otherwise return an empty string.
     *
     * Control characters and white space are removed first, so "java&#9;script:" is caught as well.
     *
     * @param string $url
     * @return string
     */
    private function getSafeUrl(string $url): string
    {
        $url = (string)preg_replace('/[\x00-\x20\x7f]+/u', '', $url);
        if ($url === '') {
            return '';
        }
        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $url, $match) === 1) {
            return in_array(strtolower($match[1]), self::SAFE_SCHEMES, true) ? $url : '';
        }

        return $url;
    }

    /**
     * Escape text for HTML content and double-quoted attribute values (quotes are encoded as well).
     *
     * @param string $value
     * @return string
     */
    private function escape(string $value): string
    {
        return (string)$this->escaper->escapeHtml($value);
    }
}
