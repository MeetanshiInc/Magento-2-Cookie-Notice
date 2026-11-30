<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Meetanshi\CookieNotice\Model\Config;

/**
 * Source model for how visitors reopen the notice.
 */
class SettingsButton implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => Config::SETTINGS_FLOATING, 'label' => __('Floating button')],
            ['value' => Config::SETTINGS_LINKS, 'label' => __('Only my own links (class mcn-open)')],
            ['value' => Config::SETTINGS_NONE, 'label' => __('None')]
        ];
    }
}
