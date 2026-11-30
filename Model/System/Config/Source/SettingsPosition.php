<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for the corner of the floating "Cookie Settings" button.
 */
class SettingsPosition implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'bottom-left', 'label' => __('Bottom left')],
            ['value' => 'bottom-right', 'label' => __('Bottom right')]
        ];
    }
}
