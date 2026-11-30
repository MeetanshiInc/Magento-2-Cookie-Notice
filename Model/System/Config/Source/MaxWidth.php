<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for the width of the floating card and the modal.
 */
class MaxWidth implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => '360', 'label' => __('Narrow (360px)')],
            ['value' => '480', 'label' => __('Standard (480px)')],
            ['value' => '640', 'label' => __('Wide (640px)')]
        ];
    }
}
