<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Meetanshi\CookieNotice\Model\Design\Shape;

/**
 * Source model for the corner style.
 */
class Radius implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => Shape::RADIUS_SQUARE, 'label' => __('Square')],
            ['value' => Shape::RADIUS_ROUNDED, 'label' => __('Rounded')],
            ['value' => Shape::RADIUS_PILL, 'label' => __('Pill')]
        ];
    }
}
