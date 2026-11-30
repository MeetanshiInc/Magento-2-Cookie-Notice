<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for what happens when a visitor closes the notice.
 */
class Behaviour implements OptionSourceInterface
{
    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 365, 'label' => __('Never show again')],
            ['value' => 1, 'label' => __('Hide for the rest of the day')],
            ['value' => 0, 'label' => __('Hide for the rest of the session')]
        ];
    }
}
