<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Meetanshi\CookieNotice\Model\Design\Shape;

/**
 * Source model for the shadow style.
 */
class Shadow implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => Shape::SHADOW_NONE, 'label' => __('None')],
            ['value' => Shape::SHADOW_SOFT, 'label' => __('Soft')],
            ['value' => Shape::SHADOW_STRONG, 'label' => __('Strong')]
        ];
    }
}
