<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source\Bar;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for the bar position.
 */
class BarPosition implements OptionSourceInterface
{
    /**
     * Top position value.
     */
    public const TOP = 'v-top';

    /**
     * Bottom position value.
     */
    public const BOTTOM = 'v-bottom';

    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::TOP, 'label' => __('Top')],
            ['value' => self::BOTTOM, 'label' => __('Bottom')]
        ];
    }
}
