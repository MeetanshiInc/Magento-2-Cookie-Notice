<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Config\Backend;

use Magento\Framework\Exception\LocalizedException;

/**
 * Limits the length of a text value to the "max" number of characters set in di.xml.
 */
class TextLength extends AbstractValidated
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
        $max = (int)$this->getData('max');

        if (mb_strlen($value) > $max) {
            throw new LocalizedException(
                __('"%1" must not be longer than %2 characters.', $this->getFieldLabel(), $max)
            );
        }
        $this->setValue($value);

        return parent::beforeSave();
    }
}
