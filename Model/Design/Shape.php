<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Design;

/**
 * Shape options (corners, shadow, button style, width) and the CSS values they stand for.
 */
class Shape
{
    public const RADIUS_SQUARE = 'square';
    public const RADIUS_ROUNDED = 'rounded';
    public const RADIUS_PILL = 'pill';

    public const SHADOW_NONE = 'none';
    public const SHADOW_SOFT = 'soft';
    public const SHADOW_STRONG = 'strong';

    public const BUTTON_FILLED = 'filled';
    public const BUTTON_OUTLINE = 'outline';
    public const BUTTON_TEXT = 'text';

    public const ANIMATION_NONE = 'none';
    public const ANIMATION_FADE = 'fade';
    public const ANIMATION_SLIDE = 'slide';

    public const WIDTHS = ['360', '480', '640'];

    /**
     * Corner radius of the notice and of its buttons.
     */
    private const RADIUS = [
        self::RADIUS_SQUARE => ['notice' => '0', 'button' => '0'],
        self::RADIUS_ROUNDED => ['notice' => '12px', 'button' => '8px'],
        self::RADIUS_PILL => ['notice' => '20px', 'button' => '999px']
    ];

    private const SHADOW = [
        self::SHADOW_NONE => 'none',
        self::SHADOW_SOFT => '0 4px 24px rgba(17, 24, 39, 0.12)',
        self::SHADOW_STRONG => '0 12px 40px rgba(0, 0, 0, 0.35)'
    ];

    /**
     * Get the CSS radius values for a corner style.
     *
     * @param string $radius
     * @return array{notice: string, button: string}
     */
    public function getRadius(string $radius): array
    {
        return self::RADIUS[$radius] ?? self::RADIUS[self::RADIUS_ROUNDED];
    }

    /**
     * Get the CSS box-shadow value for a shadow style.
     *
     * @param string $shadow
     * @return string
     */
    public function getShadow(string $shadow): string
    {
        return self::SHADOW[$shadow] ?? self::SHADOW[self::SHADOW_SOFT];
    }

    /**
     * Get all CSS values, for the admin preview.
     *
     * @return array{radius: array<string, array{notice: string, button: string}>, shadow: array<string, string>}
     */
    public function getMaps(): array
    {
        return ['radius' => self::RADIUS, 'shadow' => self::SHADOW];
    }
}
