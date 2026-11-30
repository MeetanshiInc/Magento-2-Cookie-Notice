<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Meetanshi\CookieNotice\Model\Design\Shape;

/**
 * Source model for the opening animation.
 */
class Animation implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => Shape::ANIMATION_NONE, 'label' => __('None')],
            ['value' => Shape::ANIMATION_FADE, 'label' => __('Fade in')],
            ['value' => Shape::ANIMATION_SLIDE, 'label' => __('Slide in')]
        ];
    }
}
