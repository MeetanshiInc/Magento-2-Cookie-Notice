<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Config\Backend;

use Magento\Framework\Exception\LocalizedException;

/**
 * Accepts only hex colors such as #fff, #ffffff or #ffffffcc. An empty value uses the default color.
 */
class Color extends AbstractValidated
{
    /**
     * Validate the value before it is saved.
     *
     * @return $this
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $value = $this->getSubmittedValue();

        if ($value !== '' && preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) !== 1) {
            throw new LocalizedException(
                __('"%1" must be a hex color such as #ffcc00.', $this->getFieldLabel())
            );
        }
        $this->setValue($value);

        return parent::beforeSave();
    }
}
