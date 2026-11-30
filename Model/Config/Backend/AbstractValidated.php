<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Config\Backend;

use Magento\Framework\App\Config\Value;

/**
 * Base class for backend models that validate a value before it is saved.
 */
abstract class AbstractValidated extends Value
{
    /**
     * Get the label of the field that is being saved, for error messages.
     *
     * @return string
     */
    protected function getFieldLabel(): string
    {
        $fieldConfig = $this->getData('field_config');
        if (is_array($fieldConfig) && !empty($fieldConfig['label']) && is_string($fieldConfig['label'])) {
            return (string)__($fieldConfig['label']);
        }

        return (string)$this->getPath();
    }

    /**
     * Get the value that is being saved as a trimmed string.
     *
     * @return string
     */
    protected function getSubmittedValue(): string
    {
        return trim((string)$this->getValue());
    }
}
