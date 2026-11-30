/**
 * Copyright © Meetanshi. All rights reserved.
 */
/**
 * With RequireJS (Luma, Blank) Magento starts this module from the "text/x-magento-init" block of the template.
 * Without RequireJS (Hyvä) the template loads this file with a plain script tag and puts the settings in a
 * JSON block with the id "mcn-config". In that case the module starts itself.
 */
(function (factory) {
    'use strict';

    var init,
        start;

    if (typeof define === 'function' && define.amd) {
        define([], factory);

        return;
    }

    init = factory();
    start = function () {
        var notice = document.getElementById('m-cookienotice'),
            data = document.getElementById('mcn-config');

        if (notice && data) {
            init(JSON.parse(data.textContent), notice);
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
}(function () {
    'use strict';

    var DAY_MS = 86400000,
        SCROLL_DISTANCE = 150,
        CLOSE_DELAY = 300,
        SHOWN = 'mcn--shown',
        OPEN = 'mcn--open',
        ACCEPTED = 'accepted',
        REJECTED = 'rejected',
        FOCUSABLE = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

    /**
     * Read a cookie value.
     *
     * @param {String} name
     * @return {String|null}
     */
    function readCookie(name) {
        var parts = document.cookie.split('; '),
            index,
            pair;

        for (index = 0; index < parts.length; index++) {
            pair = parts[index].split('=');

            if (pair[0] === name) {
                return decodeURIComponent(pair.slice(1).join('='));
            }
        }

        return null;
    }

    /**
     * Write a cookie for the whole site. Without an expiry date it lasts for the browser session.
     *
     * @param {String} name
     * @param {String} value
     * @param {Date|null} expires
     */
    function writeCookie(name, value, expires) {
        var cookie = name + '=' + encodeURIComponent(value) + '; path=/; SameSite=Lax';

        if (expires) {
            cookie += '; expires=' + expires.toUTCString();
        }

        if (window.location.protocol === 'https:') {
            cookie += '; Secure';
        }
        document.cookie = cookie;
    }

    /**
     * Get the expiry date for a number of days from now.
     *
     * @param {Number} days
     * @return {Date}
     */
    function inDays(days) {
        return new Date(Date.now() + days * DAY_MS);
    }

    /**
     * Get midnight at the end of today.
     *
     * @return {Date}
     */
    function endOfToday() {
        var now = new Date();

        return new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 0);
    }

    /**
     * Check a media query.
     *
     * @param {String} query
     * @return {MediaQueryList|null}
     */
    function media(query) {
        return window.matchMedia ? window.matchMedia(query) : null;
    }

    /**
     * Normalize a URL path: no trailing slash, "/" for the home page.
     *
     * @param {String} path
     * @return {String}
     */
    function normalizePath(path) {
        return path.replace(/\/+$/, '') || '/';
    }

    /**
     * Check whether a path matches a pattern. "*" matches anything, and "/folder/*" also matches "/folder".
     *
     * @param {String} path
     * @param {String} pattern
     * @return {Boolean}
     */
    function matchesPattern(path, pattern) {
        var normalized = normalizePath(pattern),
            expression = normalized.split('*').map(function (part) {
                return part.replace(/[.+?^${}()|[\]\\]/g, '\\$&');
            }).join('.*');

        if (/\/\*$/.test(normalized) && normalizePath(normalized.slice(0, -2)) === path) {
            return true;
        }

        return new RegExp('^' + expression + '$', 'i').test(path);
    }

    /**
     * Check whether the notice must not open by itself on the current page.
     *
     * @param {Object} config
     * @return {Boolean}
     */
    function isHiddenPage(config) {
        var path = window.location.pathname;

        if (config.basePath && path.indexOf(config.basePath) === 0) {
            path = path.slice(config.basePath.length);
        }
        path = normalizePath(path);

        return (config.hiddenPaths || []).some(function (pattern) {
            return matchesPattern(path, pattern);
        });
    }

    /**
     * Tell other scripts what happened, for example: document.addEventListener('mcn:accepted', ...).
     *
     * @param {String} name
     * @param {Object} detail
     */
    function emit(name, detail) {
        document.dispatchEvent(new CustomEvent('mcn:' + name, {detail: detail}));
    }

    /**
     * Convert the cookie saved by versions before 1.0.9.
     *
     * @param {Object} config
     */
    function migrateLegacyCookie(config) {
        var legacy = readCookie(config.legacyCookieName);

        if (legacy === null || readCookie(config.cookieName) !== null) {
            return;
        }

        if (legacy === '0') {
            writeCookie(config.cookieName, REJECTED, null);
        } else {
            writeCookie(config.cookieName, ACCEPTED, inDays(config.expireDays));
        }
        writeCookie(config.legacyCookieName, '', new Date(0));
    }

    return function (config, notice) {
        var root = notice.parentNode,
            badge = root.querySelector('.mcn-badge'),
            backdrop = root.querySelector('.mcn-backdrop'),
            isModal = notice.getAttribute('aria-modal') === 'true',
            reducedMotion = media('(prefers-reduced-motion: reduce)'),
            isOpen = false,
            autoHideTimer = null,
            scrollListener = null,
            returnFocus = null;

        /**
         * Set the colors, sizes and shapes as CSS variables, through the CSS object model so that
         * no inline style attribute is needed.
         */
        function applyVariables() {
            var name;

            for (name in config.variables) {
                if (Object.prototype.hasOwnProperty.call(config.variables, name)) {
                    root.style.setProperty(name, config.variables[name]);
                }
            }
        }

        /**
         * Get how long the closing animation takes.
         *
         * @return {Number}
         */
        function closeDelay() {
            return config.animation === 'none' || reducedMotion && reducedMotion.matches ? 0 : CLOSE_DELAY;
        }

        /**
         * Show an element, then start its opening animation on the next frame.
         *
         * @param {HTMLElement|null} element
         */
        function reveal(element) {
            if (!element) {
                return;
            }
            element.classList.add(SHOWN);
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () {
                    element.classList.add(OPEN);
                });
            });
        }

        /**
         * Start the closing animation of an element, then remove it from view.
         *
         * @param {HTMLElement|null} element
         */
        function conceal(element) {
            if (!element) {
                return;
            }
            element.classList.remove(OPEN);
            window.setTimeout(function () {
                if (!element.classList.contains(OPEN)) {
                    element.classList.remove(SHOWN);
                }
            }, closeDelay());
        }

        /**
         * Show or hide the "Cookie Settings" button.
         *
         * @param {Boolean} show
         */
        function toggleBadge(show) {
            if (badge) {
                badge.classList.toggle(SHOWN, show);
            }
        }

        /**
         * Stop the scroll listener.
         */
        function stopScrollWatch() {
            if (scrollListener) {
                window.removeEventListener('scroll', scrollListener);
                scrollListener = null;
            }
        }

        /**
         * Hide the notice.
         */
        function closeNotice() {
            isOpen = false;
            window.clearTimeout(autoHideTimer);
            stopScrollWatch();
            conceal(notice);
            conceal(backdrop);
            emit('closed', {value: readCookie(config.cookieName)});

            if (isModal && returnFocus && document.body.contains(returnFocus)) {
                returnFocus.focus();
            }
        }

        /**
         * The visitor accepted. The choice is remembered for the configured number of days.
         */
        function accept() {
            var expires = inDays(config.expireDays);

            writeCookie(config.cookieName, ACCEPTED, expires);
            emit('accepted', {value: ACCEPTED, expires: expires});
            toggleBadge(true);
            closeNotice();
        }

        /**
         * The visitor declined, which closes the notice. How long the choice is remembered depends
         * on the "When user closes the notice" setting: 365 days, the rest of the day or the session.
         */
        function decline() {
            var expires = null;

            if (config.behaviour === 1) {
                expires = endOfToday();
            } else if (config.behaviour > 1) {
                expires = inDays(config.behaviour);
            }
            writeCookie(config.cookieName, REJECTED, expires);
            emit('rejected', {value: REJECTED, expires: expires});
            toggleBadge(true);
            closeNotice();
        }

        /**
         * Hide the notice after the configured time and offer the "Cookie Settings" button instead.
         */
        function startAutoHide() {
            window.clearTimeout(autoHideTimer);

            if (config.autoHide > 0) {
                autoHideTimer = window.setTimeout(function () {
                    if (isOpen) {
                        toggleBadge(true);
                        closeNotice();
                    }
                }, config.autoHide * 1000);
            }
        }

        /**
         * Show the notice. A modal moves the keyboard focus to its first button, the bar and the card
         * leave the focus where it is.
         */
        function openNotice() {
            var first = notice.querySelector('.mcn__btn') || notice.querySelector(FOCUSABLE);

            isOpen = true;
            toggleBadge(false);
            reveal(backdrop);
            reveal(notice);
            startAutoHide();

            if (isModal && first) {
                returnFocus = document.activeElement;
                window.setTimeout(function () {
                    first.focus();
                }, 50);
            }
        }

        /**
         * Open the notice again (from the "Cookie Settings" button, a link or the API).
         */
        function reopen() {
            openNotice();
            emit('reopened', {value: readCookie(config.cookieName)});
        }

        /**
         * Keep the keyboard focus inside the modal and let Escape close it (the same as Decline).
         *
         * @param {KeyboardEvent} event
         */
        function onKeydown(event) {
            var items = notice.querySelectorAll(FOCUSABLE),
                first = items[0],
                last = items[items.length - 1];

            if (!isOpen || !isModal) {
                return;
            }

            if (event.key === 'Escape' && config.allowDecline) {
                event.preventDefault();
                decline();
            } else if (event.key === 'Tab' && event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (event.key === 'Tab' && !event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            } else if (event.key === 'Tab' && !notice.contains(document.activeElement)) {
                event.preventDefault();
                first.focus();
            }
        }

        /**
         * Accept after the configured number of seconds, as long as the visitor has not answered yet. This
         * also works when "Autohide" has already closed the notice, so the answer is saved and the notice
         * does not come back on the next page.
         */
        function startAutoAccept() {
            if (config.autoAccept > 0) {
                window.setTimeout(function () {
                    if (readCookie(config.cookieName) === null) {
                        accept();
                    }
                }, config.autoAccept * 1000);
            }
        }

        /**
         * Accept when a visitor who has not decided yet scrolls down the page.
         */
        function startScrollWatch() {
            if (!config.acceptOnScroll) {
                return;
            }
            scrollListener = function () {
                var top = window.pageYOffset || document.documentElement.scrollTop || 0;

                if (top > SCROLL_DISTANCE && isOpen) {
                    accept();
                }
            };
            window.addEventListener('scroll', scrollListener, {passive: true});
        }

        applyVariables();
        migrateLegacyCookie(config);

        notice.addEventListener('click', function (event) {
            var button = event.target.closest('[data-mcn-action]'),
                action = button ? button.getAttribute('data-mcn-action') : '';

            if (action === 'accept') {
                accept();
            } else if (action === 'decline') {
                decline();
            }
        });
        document.addEventListener('keydown', onKeydown);

        if (badge) {
            badge.addEventListener('click', reopen);
        }

        if (config.settingsButton !== 'none') {
            document.addEventListener('click', function (event) {
                var link = event.target.closest('.mcn-open, [data-mcn-open]');

                if (link) {
                    event.preventDefault();
                    reopen();
                }
            });
        }

        window.MeetanshiCookieNotice = {
            /**
             * @return {String|null} "accepted", "rejected" or null when the visitor has not decided yet
             */
            getConsent: function () {
                return readCookie(config.cookieName);
            },
            open: reopen,

            /**
             * Forget the visitor's choice and show the notice again.
             */
            reset: function () {
                writeCookie(config.cookieName, '', new Date(0));
                toggleBadge(false);
                openNotice();
            }
        };

        if (readCookie(config.cookieName) === null) {
            if (!isHiddenPage(config)) {
                openNotice();
                startScrollWatch();
                startAutoAccept();
            }
        } else {
            toggleBadge(true);
        }
        emit('ready', {value: readCookie(config.cookieName)});
    };
}));
