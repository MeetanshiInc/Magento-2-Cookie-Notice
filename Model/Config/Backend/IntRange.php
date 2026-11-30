<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Config\Backend;

use Magento\Framework\Exception\LocalizedException;

/**
 * Accepts only whole numbers between the "min" and "max" values set in di.xml.
 */
class IntRange extends AbstractValidated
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
        $min = (int)$this->getData('min');
        $max = (int)$this->getData('max');

        if (preg_match('/^\d{1,9}$/', $value) !== 1 || (int)$value < $min || (int)$value > $max) {
            throw new LocalizedException(
                __('"%1" must be a whole number between %2 and %3.', $this->getFieldLabel(), $min, $max)
            );
        }
        $this->setValue((string)(int)$value);

        return parent::beforeSave();
    }
}
