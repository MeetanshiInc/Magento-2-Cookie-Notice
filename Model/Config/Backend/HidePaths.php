<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model\Config\Backend;

use Magento\Framework\Exception\LocalizedException;
use Meetanshi\CookieNotice\Model\PathPattern;

/**
 * Validates the "Hide on these pages" list: one URL path per line, "*" as a wildcard.
 */
class HidePaths extends AbstractValidated
{
    /**
     * Validate and tidy the list before it is saved.
     *
     * @return $this
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $lines = [];
        foreach (preg_split('/\R/', $this->getSubmittedValue()) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (preg_match(PathPattern::REGEX, $line) !== 1) {
                throw new LocalizedException(
                    __(
                        '"%1": "%2" is not a valid path. Each line must start with / and may use * as a wildcard, '
                        . 'for example /checkout/*',
                        $this->getFieldLabel(),
                        mb_substr($line, 0, 60)
                    )
                );
            }
            $lines[] = $line;
        }
        if (count($lines) > PathPattern::MAX_LINES) {
            throw new LocalizedException(
                __('"%1" can have at most %2 lines.', $this->getFieldLabel(), PathPattern::MAX_LINES)
            );
        }
        $this->setValue(implode("\n", $lines));

        return parent::beforeSave();
    }
}
