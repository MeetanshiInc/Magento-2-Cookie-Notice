<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Config\Backend;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Accepts only values that are offered by the "source" option model set in di.xml.
 */
class AllowedValues extends AbstractValidated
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
        $source = $this->getData('source');
        $allowed = [];
        if ($source instanceof OptionSourceInterface) {
            foreach ($source->toOptionArray() as $option) {
                if (isset($option['value']) && is_scalar($option['value'])) {
                    $allowed[] = (string)$option['value'];
                }
            }
        }

        if (!in_array($value, $allowed, true)) {
            throw new LocalizedException(
                __('"%1" has a value that is not allowed.', $this->getFieldLabel())
            );
        }

        return parent::beforeSave();
    }
}
