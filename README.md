# Meetanshi Cookie Notice for Magento 2

A simple, customizable cookie notice bar, card or modal for your Magento 2 store. It is free.

This extension **shows a notice and remembers the visitor's answer**. It does not block cookies or scripts by itself. For full cookie consent management (cookie categories, script blocking, Google Consent Mode, consent logs), see [Meetanshi Google Consent Mode V2](https://meetanshi.com/magento-2-google-consent-mode.html).

- Version: 1.0.9
- Magento Open Source and Adobe Commerce 2.4.7 to 2.4.9
- PHP 8.2, 8.3, 8.4 and 8.5
- Themes: Luma and Hyvä (tested with Hyvä Default 1.5.4). No separate Hyvä compatibility module is needed.

## Features

- **Layouts**: a bar at the top or bottom, a floating card in any corner, or a centered modal.
- **Design**: Light, Dark, Minimal and Brand presets, colors, corners, shadow, animation, button style (filled, outline or text link), border and width, with a live preview in the admin.
- **Mobile first**: on small screens the notice becomes a bottom sheet with large buttons.
- **Buttons**: Accept, Decline and a privacy policy link, or fewer. With "Accept only" the button says "Got it".
- **Cookie Settings button**: lets visitors change their answer later. Any element with the class `mcn-open` opens the notice too.
- **Hide on pages**: checkout, the privacy policy page, or your own list of paths (with `*` wildcards).
- **Message HTML**: `<strong>`, `<em>`, `<br>` and links. Put `{privacy_policy_link}` where the policy link should go.
- **Translations**: default texts in English, French, German, Spanish, Italian, Dutch and Portuguese.
- **Accessible**: screen reader roles, keyboard support, a visible focus outline, and no animation for visitors who turn off motion on their device.
- **Fast and safe**: one small script, no jQuery, no inline scripts or styles (works with a strict Content Security Policy), and no requests to other websites.

## Installation

```
php bin/magento module:enable Meetanshi_CookieNotice
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy -f
php bin/magento cache:flush
```

Settings: **Stores > Configuration > Meetanshi > Cookie Notice**.

## The visitor's answer

The answer is stored in the first-party cookie `mcn_consent` with the value `accepted` or `rejected` (`SameSite=Lax`, plus `Secure` on HTTPS). When the cookie is missing, the visitor has not answered yet.

Visitors who answered under version 1.0.8 or older (cookie `cookienotice`) are converted automatically.

## For developers

### Events

The notice dispatches these events on `document`:

| Event | When | `event.detail` |
|---|---|---|
| `mcn:ready` | The notice has started | `{ value }` |
| `mcn:accepted` | The visitor accepted (button, auto accept or scroll) | `{ value: 'accepted', expires }` |
| `mcn:rejected` | The visitor declined (button or Esc in the modal) | `{ value: 'rejected', expires }` |
| `mcn:closed` | The notice was closed for any reason | `{ value }` |
| `mcn:reopened` | The visitor opened the notice again | `{ value }` |

`value` is `'accepted'`, `'rejected'` or `null`. `expires` is a `Date`, or `null` for a session cookie.

Example: load your own script only after the visitor accepts.

```js
function loadMyScript() {
    var script = document.createElement('script');

    script.src = 'https://example.com/tracking.js';
    document.head.appendChild(script);
}

if (window.MeetanshiCookieNotice && window.MeetanshiCookieNotice.getConsent() === 'accepted') {
    loadMyScript();
} else {
    document.addEventListener('mcn:accepted', loadMyScript, { once: true });
}
```

### JavaScript API

| Call | What it does |
|---|---|
| `MeetanshiCookieNotice.getConsent()` | Returns `'accepted'`, `'rejected'` or `null` |
| `MeetanshiCookieNotice.open()` | Opens the notice |
| `MeetanshiCookieNotice.reset()` | Forgets the answer and opens the notice |

The API exists after the notice script has started (after `mcn:ready`).

### Open the notice from your own link

```html
<a href="#" class="mcn-open">Cookie Settings</a>
```

This works unless "Cookie Settings Button" is set to "None".

### Hyvä

Hyvä has no RequireJS. On Hyvä pages (layout handle `hyva_default`) the template prints the settings in
`<script type="application/json" id="mcn-config">` and loads `notice.js` with a normal `<script src defer>` tag.
The script then starts by itself. Events, the JavaScript API and `mcn-open` links work the same as on Luma.

After switching a store between Luma and Hyvä, flush the cache so that no page of the other theme is served.

### Styling

All colors and sizes are CSS variables on `.mcn-root` (for example `--mcn-bg`, `--mcn-accept-bg`, `--mcn-radius`). The class names start with `mcn` (`.mcn`, `.mcn__btn`, `.mcn-badge`). The stylesheet is `view/base/web/css/notice.css`.

## Support

[meetanshi.com](https://meetanshi.com/magento-2-cookie-notice.html) · help@meetanshi.com
