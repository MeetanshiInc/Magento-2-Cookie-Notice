/**
 * Copyright © Meetanshi. All rights reserved.
 */
define([], function () {
    'use strict';

    var HEX = /^#(?:[0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i,
        MIN_CONTRAST = 4.5,
        TOKEN = '{privacy_policy_link}',
        ALL_BUTTONS = 'accept_decline_policy',
        ALLOWED_TAGS = ['A', 'STRONG', 'EM', 'BR'],
        REMOVED_TAGS = ['SCRIPT', 'STYLE', 'IFRAME', 'OBJECT', 'EMBED', 'TEMPLATE', 'SVG', 'MATH', 'NOSCRIPT',
            'TEXTAREA', 'SELECT', 'OPTION', 'TITLE', 'HEAD', 'FORM', 'BUTTON', 'INPUT', 'IMG', 'VIDEO', 'AUDIO'],
        LAYOUTS = {
            'v-bar': 'bar',
            'v-box': 'card',
            'v-modal': 'modal'
        };

    /**
     * Get the relative luminance of a hex color (WCAG 2 formula). The alpha channel is ignored.
     *
     * @param {String} hex
     * @return {Number}
     */
    function luminance(hex) {
        var value = hex.replace('#', ''),
            channels;

        if (value.length === 3) {
            value = value[0] + value[0] + value[1] + value[1] + value[2] + value[2];
        }
        channels = [0, 2, 4].map(function (start) {
            var channel = parseInt(value.substr(start, 2), 16) / 255;

            return channel <= 0.03928 ? channel / 12.92 : Math.pow((channel + 0.055) / 1.055, 2.4);
        });

        return 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
    }

    /**
     * Get the contrast ratio of two hex colors.
     *
     * @param {String} first
     * @param {String} second
     * @return {Number}
     */
    function contrast(first, second) {
        var a = luminance(first),
            b = luminance(second);

        return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
    }

    /**
     * Keep http, https, mailto and relative URLs. Same rules as the storefront (Model\\Message\\Sanitizer).
     *
     * @param {String|null} url
     * @return {String}
     */
    function safeUrl(url) {
        var value = (url || '').replace(/[\u0000-\u0020\u007f]+/g, ''),
            scheme = /^([a-z][a-z0-9+.-]*):/i.exec(value);

        if (scheme) {
            return ['http', 'https', 'mailto'].indexOf(scheme[1].toLowerCase()) >= 0 ? value : '';
        }

        return value;
    }

    /**
     * Copy text, putting the privacy policy link where the token is.
     *
     * @param {Node} target
     * @param {String} text
     * @param {Function} makeLink
     */
    function appendText(target, text, makeLink) {
        text.split(TOKEN).forEach(function (part, index) {
            if (index > 0) {
                target.appendChild(makeLink());
            }
            target.appendChild(document.createTextNode(part));
        });
    }

    /**
     * Copy the allowed parts of a parsed node. The result is built with createElement and text nodes,
     * so nothing from the message can run in the admin.
     *
     * @param {Node} node
     * @param {Function} makeLink
     * @return {DocumentFragment}
     */
    function safeNode(node, makeLink) {
        var fragment = document.createDocumentFragment(),
            tag = node.nodeName,
            copy,
            href;

        if (node.nodeType === 3) {
            appendText(fragment, node.nodeValue, makeLink);

            return fragment;
        }

        if (node.nodeType !== 1 || REMOVED_TAGS.indexOf(tag) >= 0) {
            return fragment;
        }
        href = tag === 'A' ? safeUrl(node.getAttribute('href')) : '';

        if (ALLOWED_TAGS.indexOf(tag) < 0 || tag === 'A' && !href) {
            Array.prototype.forEach.call(node.childNodes, function (child) {
                fragment.appendChild(safeNode(child, makeLink));
            });

            return fragment;
        }
        copy = document.createElement(tag.toLowerCase());

        if (href) {
            copy.className = 'mcn__link';
            copy.setAttribute('href', href);
        }
        Array.prototype.forEach.call(node.childNodes, function (child) {
            copy.appendChild(safeNode(child, makeLink));
        });
        fragment.appendChild(copy);

        return fragment;
    }

    return function (config, element) {
        var root = element.querySelector('.mcn-root'),
            notice = root.querySelector('.mcn'),
            backdrop = root.querySelector('.mcn-backdrop'),
            stage = element.querySelector('.mcn-stage'),
            contrastList = element.querySelector('[data-mcn-contrast]'),
            form = document.getElementById('config-edit-form') || document;

        /**
         * Get a form field by its logical key.
         *
         * @param {String} key
         * @return {HTMLElement|null}
         */
        function field(key) {
            return document.getElementById(config.ids[key]);
        }

        /**
         * Get the trimmed value of a form field.
         *
         * @param {String} key
         * @return {String}
         */
        function value(key) {
            var input = field(key);

            return input ? String(input.value).trim() : '';
        }

        /**
         * Get a color field value, or the default color when the field is empty or not valid.
         *
         * @param {String} key
         * @return {String}
         */
        function color(key) {
            var current = value(key);

            return HEX.test(current) ? current : config.defaults[key];
        }

        /**
         * Get the layout (bar, card or modal) and its position.
         *
         * @return {Array}
         */
        function layout() {
            var name = LAYOUTS[value('type')] || 'bar';

            if (name === 'bar') {
                return [name, (value('barPosition') || 'v-bottom').slice(2)];
            }

            if (name === 'card') {
                return [name, (value('boxPosition') || 'v-bottom-right').slice(2)];
            }

            return [name, 'center'];
        }

        /**
         * Get the CSS variables for the current settings.
         *
         * @return {Object}
         */
        function variables() {
            var radius = config.shapes.radius[value('radius')] || config.shapes.radius.rounded;

            return {
                '--mcn-bg': color('bg'),
                '--mcn-text': color('text'),
                '--mcn-title-color': color('titleColor'),
                '--mcn-accept-bg': color('acceptBg'),
                '--mcn-accept-color': color('acceptColor'),
                '--mcn-decline-bg': color('declineBg'),
                '--mcn-decline-color': color('declineColor'),
                '--mcn-link': color('link'),
                '--mcn-border-color': color('borderColor'),
                '--mcn-radius': radius.notice,
                '--mcn-btn-radius': radius.button,
                '--mcn-shadow': config.shapes.shadow[value('shadow')] || config.shapes.shadow.strong,
                '--mcn-max-width': (value('maxWidth') || '480') + 'px',
                '--mcn-font': value('font') === 'system' ? config.systemFont : 'inherit',
                '--mcn-align': value('align') || 'left',
                '--mcn-title-size': (value('titleSize') || '16') + 'px',
                '--mcn-message-size': (value('messageSize') || '14') + 'px'
            };
        }

        /**
         * Get a text field, or its default when "Default message" is selected or the field is empty.
         *
         * @param {String} key
         * @param {String} fallback
         * @return {String}
         */
        function text(key, fallback) {
            return value('show') === 'custom' && value(key) ? value(key) : fallback;
        }

        /**
         * Create the privacy policy link.
         *
         * @return {HTMLElement}
         */
        function makeLink() {
            var link = document.createElement('a');

            link.className = 'mcn__link';
            link.href = '#';
            link.textContent = text('policyText', config.texts.policyText);

            return link;
        }

        /**
         * Show the message with the allowed HTML, and the privacy policy link where it belongs.
         */
        function renderMessage() {
            var target = root.querySelector('[data-mcn-message]'),
                message = text('message', config.texts.message),
                parsed = new DOMParser().parseFromString('<div>' + message + '</div>', 'text/html').body;

            target.textContent = '';
            Array.prototype.forEach.call(parsed.childNodes, function (child) {
                target.appendChild(safeNode(child, makeLink));
            });

            if (message.indexOf(TOKEN) < 0 && (value('visible') || ALL_BUTTONS) === ALL_BUTTONS) {
                target.appendChild(document.createTextNode(' '));
                target.appendChild(makeLink());
            }
        }

        /**
         * Show the texts and the buttons chosen in "Buttons to Show".
         */
        function updateTexts() {
            var acceptOnly = value('visible') === 'accept',
                decline = root.querySelector('.mcn__btn--decline');

            root.querySelector('[data-mcn-text="title"]').textContent = text('title', config.texts.title);
            root.querySelector('[data-mcn-text="acceptText"]').textContent = text(
                'acceptText',
                acceptOnly ? config.texts.gotItText : config.texts.acceptText
            );
            decline.textContent = text('declineText', config.texts.declineText);
            decline.hidden = acceptOnly;
            renderMessage();
        }

        /**
         * List the text and background pairs that are hard to read.
         */
        function updateContrast() {
            var background = color('bg'),
                filled = (value('buttonStyle') || 'filled') === 'filled',
                checks = [
                    [config.labels.text, color('text'), background],
                    [config.labels.title, color('titleColor'), background],
                    [config.labels.link, color('link'), background]
                ],
                low;

            if (filled) {
                checks.push([config.labels.accept, color('acceptColor'), color('acceptBg')]);
                checks.push([config.labels.decline, color('declineColor'), color('declineBg')]);
            } else {
                checks.push([config.labels.acceptOutline, color('acceptBg'), background]);
            }
            low = checks.filter(function (check) {
                return contrast(check[1], check[2]) < MIN_CONTRAST;
            });
            contrastList.textContent = '';

            if (!low.length) {
                contrastList.appendChild(document.createElement('li')).textContent = config.labels.ok;
                contrastList.className = 'mcn-admin-preview__contrast mcn-admin-preview__contrast--ok';

                return;
            }
            contrastList.className = 'mcn-admin-preview__contrast mcn-admin-preview__contrast--low';
            low.forEach(function (check) {
                contrastList.appendChild(document.createElement('li')).textContent = config.labels.low
                    .replace('%1', check[0])
                    .replace('%2', contrast(check[1], check[2]).toFixed(1));
            });
        }

        /**
         * Redraw the preview from the current form values.
         */
        function update() {
            var current = layout(),
                isModal = current[0] === 'modal',
                styles = variables(),
                classes = [
                    'mcn', 'mcn--shown', 'mcn--open', 'mcn--anim-none',
                    'mcn--' + current[0], 'mcn--' + current[1], 'mcn--btn-' + (value('buttonStyle') || 'filled')
                ];

            if (value('border') === '1') {
                classes.push('mcn--border');
            }
            notice.className = classes.join(' ');
            backdrop.classList.toggle('mcn--shown', isModal);
            backdrop.classList.toggle('mcn--open', isModal);
            Object.keys(styles).forEach(function (name) {
                root.style.setProperty(name, styles[name]);
            });
            element.style.setProperty('--mcn-brand-accent', color('acceptBg'));
            updateTexts();
            updateContrast();
        }

        /**
         * Set a form field and let Magento and the color fields know about the change.
         *
         * @param {String} key
         * @param {String} newValue
         */
        function setField(key, newValue) {
            var input = field(key),
                inherit = input ? document.getElementById(input.id + '_inherit') : null;

            if (!input) {
                return;
            }

            if (inherit && inherit.checked) {
                inherit.click();
            }
            input.value = newValue;
            input.dispatchEvent(new Event('input', {bubbles: true}));
            input.dispatchEvent(new Event('change', {bubbles: true}));
        }

        /**
         * Fill the design fields from a preset. The brand preset keeps the accent (accept button) color
         * and picks readable text colors for it.
         *
         * @param {String} code
         */
        function applyPreset(code) {
            var values = Object.assign({}, config.presets[code].values),
                accent = color('acceptBg'),
                readableOnWhite = contrast(accent, '#ffffff') >= MIN_CONTRAST;

            if (code === 'brand') {
                values.acceptBg = accent;
                values.acceptColor = contrast(accent, '#ffffff') >= contrast(accent, '#111827') ? '#ffffff' : '#111827';
                values.declineColor = readableOnWhite ? accent : '#111827';
                values.link = readableOnWhite ? accent : '#1d4ed8';
            }
            Object.keys(values).forEach(function (key) {
                setField(key, values[key]);
            });
            update();
        }

        /**
         * Switch the preview between desktop and mobile width.
         *
         * @param {String} device
         */
        function setDevice(device) {
            stage.classList.toggle('mcn-stage--mobile', device === 'mobile');
            element.querySelectorAll('[data-mcn-device]').forEach(function (button) {
                button.setAttribute('aria-pressed', String(button.getAttribute('data-mcn-device') === device));
            });
        }

        element.addEventListener('click', function (event) {
            var preset = event.target.closest('[data-mcn-preset]'),
                device = event.target.closest('[data-mcn-device]');

            if (preset) {
                applyPreset(preset.getAttribute('data-mcn-preset'));
            } else if (device) {
                setDevice(device.getAttribute('data-mcn-device'));
            }
        });
        form.addEventListener('input', update);
        form.addEventListener('change', update);
        update();
    };
});
