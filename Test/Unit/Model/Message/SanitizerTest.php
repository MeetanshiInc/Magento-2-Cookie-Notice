<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Test\Unit\Model\Message;

use Magento\Framework\Escaper;
use Meetanshi\CookieNotice\Model\Message\Sanitizer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the notice message sanitizer.
 */
class SanitizerTest extends TestCase
{
    /**
     * @var Sanitizer
     */
    private $sanitizer;

    /**
     * @inheritDoc
     */
    protected function setUp(): void
    {
        $this->sanitizer = new Sanitizer(new Escaper());
    }

    /**
     * Allowed markup is kept, everything else is removed or escaped.
     *
     * @param string $input
     * @param string $expected
     * @return void
     */
    #[DataProvider('messages')]
    public function testSanitize(string $input, string $expected): void
    {
        $this->assertSame($expected, $this->sanitizer->sanitize($input));
    }

    /**
     * Inputs and expected outputs.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function messages(): array
    {
        return [
            'plain text' => ['We use cookies.', 'We use cookies.'],
            'empty' => ['   ', ''],
            'special characters' => ['Tom & "Jerry" <3', 'Tom &amp; &quot;Jerry&quot; &lt;3'],
            'allowed tags' => [
                '<strong>Bold</strong>, <em>it</em><br/>next',
                '<strong>Bold</strong>, <em>it</em><br>next'
            ],
            'attributes on allowed tags are dropped' => [
                '<strong style="color:red" onclick="x()" class="a">B</strong>',
                '<strong>B</strong>'
            ],
            'unknown tags keep their text' => ['<span><u>Under</u></span> <h1>Head</h1>', 'Under Head'],
            'safe link' => [
                '<a href="https://example.com/p?a=1&b=2" style="x" onclick="y">Read</a>',
                '<a class="mcn__link" href="https://example.com/p?a=1&amp;b=2">Read</a>'
            ],
            'relative link' => ['<a href="/privacy">P</a>', '<a class="mcn__link" href="/privacy">P</a>'],
            'mailto link' => ['<a href="mailto:a@b.c">M</a>', '<a class="mcn__link" href="mailto:a@b.c">M</a>'],
            'new window link gets rel' => [
                '<a href="/p" target="_blank" rel="opener">P</a>',
                '<a class="mcn__link" href="/p" target="_blank" rel="noopener noreferrer">P</a>'
            ],
            'other target ignored' => ['<a href="/p" target="evil">P</a>', '<a class="mcn__link" href="/p">P</a>'],
            'script removed with content' => ['Hi<script>alert(1)</script>!', 'Hi!'],
            'style removed with content' => ['Hi<style>body{display:none}</style>!', 'Hi!'],
            'img onerror removed' => ['<img src=x onerror=alert(1)>Hi', 'Hi'],
            'svg onload removed' => ['<svg onload=alert(1)><text>x</text></svg>Hi', 'Hi'],
            'iframe removed' => ['<iframe src="javascript:alert(1)"></iframe>Hi', 'Hi'],
            'javascript url' => ['<a href="javascript:alert(1)">X</a>', 'X'],
            'javascript url, mixed case and spaces' => ['<a href=" JaVaScRiPt:alert(1)">X</a>', 'X'],
            'javascript url with entity tab' => ['<a href="java&#9;script:alert(1)">X</a>', 'X'],
            'javascript url with entities' => ['<a href="&#106;avascript:alert(1)">X</a>', 'X'],
            'data url' => ['<a href="data:text/html;base64,PHNjcmlwdD4=">X</a>', 'X'],
            'vbscript url' => ['<a href="vbscript:msgbox(1)">X</a>', 'X'],
            'link without href' => ['<a>X</a>', 'X'],
            'comment removed' => ['A<!-- <script>x</script> -->B', 'AB'],
            'broken markup' => ['<strong>open <em>nested</strong> end', '<strong>open <em>nested</em></strong> end'],
            'closing div does not escape the wrapper' => ['</div><script>alert(1)</script>x', 'x'],
            'token is kept as text' => ['See {privacy_policy_link}.', 'See {privacy_policy_link}.'],
            'unicode' => ['Nous utilisons des cookies – très bien', 'Nous utilisons des cookies – très bien']
        ];
    }
}
