<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source\Box;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for the popup (box) position.
 */
class BoxPosition implements OptionSourceInterface
{
    /**
     * Top left position value.
     */
    public const TOPLEFT = 'v-top-left';

    /**
     * Top right position value.
     */
    public const TOPRIGHT = 'v-top-right';

    /**
     * Bottom left position value.
     */
    public const BOTTOMLEFT = 'v-bottom-left';

    /**
     * Bottom right position value.
     */
    public const BOTTOMRIGHT = 'v-bottom-right';

    /**
     * Center position value.
     */
    public const CENTER = 'v-center';

    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::TOPLEFT, 'label' => __('Top left')],
            ['value' => self::TOPRIGHT, 'label' => __('Top right')],
            ['value' => self::BOTTOMLEFT, 'label' => __('Bottom left')],
            ['value' => self::BOTTOMRIGHT, 'label' => __('Bottom right')],
            ['value' => self::CENTER, 'label' => __('Center')]
        ];
    }
}
