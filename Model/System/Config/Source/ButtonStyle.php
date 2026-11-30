<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Meetanshi\CookieNotice\Model\Design\Shape;

/**
 * Source model for the button style.
 */
class ButtonStyle implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => Shape::BUTTON_FILLED, 'label' => __('Filled')],
            ['value' => Shape::BUTTON_OUTLINE, 'label' => __('Outline')],
            ['value' => Shape::BUTTON_TEXT, 'label' => __('Text link')]
        ];
    }
}
