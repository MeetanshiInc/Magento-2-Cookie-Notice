/**
 * Copyright © Meetanshi. All rights reserved.
 */
define([
    'jquery',
    'mage/translate',
    'mage/validation'
], function ($) {
    'use strict';

    var HEX = /^#(?:[0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i,
        RANGE_CLASS = /(?:^|\s)mcn-range-(\d+)-(\d+)(?:\s|$)/,
        PATH = /^\/[A-Za-z0-9_./*~%+-]{0,199}$/,
        MAX_PATHS = 50,
        FIELDS = '.validate-mcn-range, .validate-mcn-color, .validate-mcn-paths, [class*="maximum-length-"]';

    /**
     * Get the allowed range from the mcn-range-MIN-MAX class of a field.
     *
     * @param {HTMLElement} element
     * @return {Array|null}
     */
    function getRange(element) {
        var match = RANGE_CLASS.exec(element.className);

        return match ? [parseInt(match[1], 10), parseInt(match[2], 10)] : null;
    }

    $.validator.addMethod(
        'validate-mcn-color',
        function (value) {
            return value.trim() === '' || HEX.test(value.trim());
        },
        $.mage.__('Please enter a valid hex color, for example #ffcc00.')
    );

    $.validator.addMethod(
        'validate-mcn-range',
        function (value, element) {
            var range = getRange(element),
                number = value.trim();

            if (number === '' || !range) {
                return true;
            }

            return /^\d{1,9}$/.test(number) && parseInt(number, 10) >= range[0] && parseInt(number, 10) <= range[1];
        },
        function (params, element) {
            var range = getRange(element) || [0, 0];

            return $.mage.__('Please enter a whole number from %1 to %2.')
                .replace('%1', range[0])
                .replace('%2', range[1]);
        }
    );

    $.validator.addMethod(
        'validate-mcn-paths',
        function (value) {
            var lines = value.split(/\r?\n/).map(function (line) {
                return line.trim();
            }).filter(Boolean);

            return lines.length <= MAX_PATHS && lines.every(function (line) {
                return PATH.test(line);
            });
        },
        $.mage.__(
            'Write one path per line. Each path must start with / and may use * as a wildcard, ' +
            'for example /checkout/*. At most 50 lines.'
        )
    );

    // Magento checks a field only after the first Save click. Check it as soon as the visitor leaves it,
    // and keep checking while it shows an error, so the message disappears as soon as the value is fixed.
    $(document).on('focusout', FIELDS, function () {
        $(this).valid();
    });
    $(document).on('input', FIELDS, function () {
        if ($(this).hasClass('mage-error')) {
            $(this).valid();
        }
    });

    return function () {};
});
