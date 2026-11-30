<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for the notice font sizes (in pixels).
 */
class Fontsize implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 14, 'label' => __('Small')],
            ['value' => 16, 'label' => __('Medium')],
            ['value' => 18, 'label' => __('Large')]
        ];
    }
}
