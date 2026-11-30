<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Meetanshi\CookieNotice\Model\Config;

/**
 * Source model for the buttons shown in the notice.
 */
class VisibleButtons implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => Config::BUTTONS_ALL, 'label' => __('Accept, Decline and Privacy Policy link')],
            ['value' => Config::BUTTONS_ACCEPT_DECLINE, 'label' => __('Accept and Decline')],
            ['value' => Config::BUTTONS_ACCEPT, 'label' => __('Accept only')]
        ];
    }
}
