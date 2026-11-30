<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\System\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for the privacy policy link target.
 */
class Target implements OptionSourceInterface
{
    /**
     * Open the link in the same window.
     */
    public const SAME_WINDOW = '_self';

    /**
     * Open the link in a new window.
     */
    public const NEW_WINDOW = '_blank';

    /**
     * Return the available options.
     *
     * @return array<int, array{value: string|int, label: \Magento\Framework\Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::SAME_WINDOW, 'label' => __('Same Window')],
            ['value' => self::NEW_WINDOW, 'label' => __('New Window')]
        ];
    }
}
