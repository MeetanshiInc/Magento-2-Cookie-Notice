<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Design;

/**
 * Ready-made designs. In the admin a preset fills the design fields, which can still be changed afterwards.
 *
 * Keys are the logical field keys used by the admin preview (see \Meetanshi\CookieNotice\Block\Adminhtml\Preview).
 */
class Presets
{
    public const DARK = [
        'bg' => '#111827',
        'text' => '#d1d5db',
        'titleColor' => '#ffffff',
        'acceptBg' => '#ffffff',
        'acceptColor' => '#111827',
        'declineBg' => '#374151',
        'declineColor' => '#ffffff',
        'link' => '#93c5fd',
        'borderColor' => '#374151',
        'radius' => Shape::RADIUS_ROUNDED,
        'shadow' => Shape::SHADOW_STRONG,
        'buttonStyle' => Shape::BUTTON_FILLED,
        'border' => '0'
    ];

    private const LIGHT = [
        'bg' => '#ffffff',
        'text' => '#374151',
        'titleColor' => '#111827',
        'acceptBg' => '#111827',
        'acceptColor' => '#ffffff',
        'declineBg' => '#f3f4f6',
        'declineColor' => '#111827',
        'link' => '#1d4ed8',
        'borderColor' => '#e5e7eb',
        'radius' => Shape::RADIUS_ROUNDED,
        'shadow' => Shape::SHADOW_SOFT,
        'buttonStyle' => Shape::BUTTON_FILLED,
        'border' => '1'
    ];

    private const MINIMAL = [
        'bg' => '#ffffff',
        'text' => '#4b5563',
        'titleColor' => '#111827',
        'acceptBg' => '#111827',
        'acceptColor' => '#ffffff',
        'declineBg' => '#ffffff',
        'declineColor' => '#111827',
        'link' => '#111827',
        'borderColor' => '#d1d5db',
        'radius' => Shape::RADIUS_SQUARE,
        'shadow' => Shape::SHADOW_NONE,
        'buttonStyle' => Shape::BUTTON_OUTLINE,
        'border' => '1'
    ];

    /**
     * The brand preset keeps the store's accent color (the accept button color). The admin preview script
     * works out readable text colors for it, so only the fixed values are listed here.
     */
    private const BRAND = [
        'bg' => '#ffffff',
        'text' => '#374151',
        'titleColor' => '#111827',
        'declineBg' => '#ffffff',
        'borderColor' => '#e5e7eb',
        'radius' => Shape::RADIUS_PILL,
        'shadow' => Shape::SHADOW_SOFT,
        'buttonStyle' => Shape::BUTTON_FILLED,
        'border' => '1'
    ];

    /**
     * Get all presets with their labels.
     *
     * @return array<string, array{label: string, values: array<string, string>}>
     */
    public function getAll(): array
    {
        return [
            'light' => ['label' => (string)__('Light'), 'values' => self::LIGHT],
            'dark' => ['label' => (string)__('Dark'), 'values' => self::DARK],
            'minimal' => ['label' => (string)__('Minimal'), 'values' => self::MINIMAL],
            'brand' => ['label' => (string)__('Brand'), 'values' => self::BRAND]
        ];
    }
}
