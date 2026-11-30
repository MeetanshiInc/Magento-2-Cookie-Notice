/**
 * Copyright © Meetanshi. All rights reserved.
 */
define([], function () {
    'use strict';

    var HEX = /^#(?:[0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i,
        BARE_HEX = /^(?:[0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i;

    /**
     * Convert #rgb, #rrggbb or #rrggbbaa to #rrggbb, which is the only format a color input accepts.
     *
     * @param {String} hex
     * @return {String}
     */
    function toPickerValue(hex) {
        var value = hex.toLowerCase();

        if (value.length === 4) {
            value = '#' + value[1] + value[1] + value[2] + value[2] + value[3] + value[3];
        }

        return value.slice(0, 7);
    }

    return function (config, wrapper) {
        var text = wrapper.querySelector('input[type="text"]'),
            picker = document.createElement('input'),
            label = text ? document.querySelector('label[for="' + text.id + '"]') : null;

        if (!text) {
            return;
        }

        /**
         * Copy a typed color to the picker.
         */
        function syncFromText() {
            var value = text.value.trim();

            if (BARE_HEX.test(value)) {
                value = '#' + value;
                text.value = value;
            }

            if (HEX.test(value)) {
                picker.value = toPickerValue(value);
            }
        }

        picker.type = 'color';
        picker.className = 'mcn-color-picker';
        picker.setAttribute('aria-label', label ? label.textContent.trim() : text.name);
        picker.value = HEX.test(text.value.trim()) ? toPickerValue(text.value.trim()) : '#000000';

        picker.addEventListener('input', function () {
            text.value = picker.value.toUpperCase();
            text.dispatchEvent(new Event('change', {bubbles: true}));
        });
        text.addEventListener('input', syncFromText);
        text.addEventListener('blur', syncFromText);

        text.setAttribute('maxlength', '9');
        text.setAttribute('spellcheck', 'false');
        text.setAttribute('autocomplete', 'off');
        wrapper.insertBefore(picker, text);
        syncFromText();
    };
});
