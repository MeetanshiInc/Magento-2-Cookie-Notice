# Changelog

## 1.0.9

Compatible with Magento Open Source and Adobe Commerce 2.4.7 to 2.4.9, PHP 8.2 to 8.5.

### New
- Three layouts: bar (top or bottom), floating card (any corner or center) and centered modal.
- Style presets (Dark, Light, Minimal, Brand), corner roundness, shadow, animation, button style (filled, outline, text link), card width and border.
- Live preview in the admin, with a phone, tablet and desktop switch and a color contrast check.
- Color picker with a hex field (no third-party script), and inline error messages under every field.
- "Buttons to Show": Accept + Decline + privacy link, Accept + Decline, or Accept only ("Got it").
- "Cookie Settings" button (floating, your own links, or none) so visitors can change their answer. Any link with the class `mcn-open` opens the notice.
- Hide the notice on the privacy policy page, on checkout pages, or on your own list of paths (with `*` wildcards).
- Message supports bold, italic, line breaks and links, and the `{privacy_policy_link}` placeholder.
- Default texts in French, German, Spanish, Italian, Dutch and Portuguese.
- Developer events (`mcn:ready`, `mcn:accepted`, `mcn:rejected`, `mcn:closed`, `mcn:reopened`) and a small JavaScript API (`MeetanshiCookieNotice.getConsent()`, `.open()`, `.reset()`).
- Hyvä theme support, built in (no separate compatibility module): the notice starts without RequireJS on Hyvä pages, and keeps working on the Luma based checkout.
- Mobile bottom sheet, keyboard support, screen reader roles, visible focus outline, and no animation for visitors who turn motion off.

### Changed
- "Accept Cookies Automatically" now saves the answer even when "Autohide" closed the notice first (before, the answer was lost and the notice came back on the next page). It never overrides a Decline.
- When Enable Cookie Notice is set to No, the Content, Buttons and Design groups are hidden too (before, only their fields were hidden).
- Saving the settings clears the Full Page Cache, so a changed or disabled notice reaches pages that were already cached.
- The notice is now one stylesheet and one small script (no jQuery, no inline scripts or styles), so it works with a strict Content Security Policy.
- The visitor's answer is stored in the cookie `mcn_consent` (`SameSite=Lax`, `Secure` on HTTPS). The old `cookienotice` cookie is converted automatically.
- "When User Closes the Notice" now works as described: never show again (365 days), hide for the rest of the day, or hide for the session.
- The Decline button now stores the answer "rejected" instead of acting like Accept.
- The README and admin texts no longer claim "GDPR compliant". The extension shows a notice and remembers the answer.
- Google Fonts are no longer loaded. The notice uses your theme font, or a system font stack.
- All existing configuration paths are kept, so saved settings survive the update.

### Fixed
- Settings saved from the admin are now validated (numbers, colors, text length, allowed values, paths).
- Colors, sizes and fonts are checked again when the page is built, so a bad value in the database cannot break the page or inject CSS.
- Privacy policy link is built with Magento's CMS page helper and gets `rel="noopener noreferrer"` when it opens in a new window.
- CSP whitelist file used a wrong schema address.
- Stray `.DS_Store` files removed from the package.

### Security
- All output is escaped for its context. The message HTML is cleaned with an allow-list (a, strong, em, br; links only to http, https, mailto and relative URLs).
- No request to another website when the page loads.
- Removed the bundled third-party color picker script.
- The settings page needs the permission `Meetanshi_CookieNotice::cookienotice`.

### Removed
- Third-party `jscolor.js`, the Google Fonts request, inline scripts, and the unused widget code.

## 1.0.8
- Previous release.
