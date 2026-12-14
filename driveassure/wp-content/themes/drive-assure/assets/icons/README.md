# Content icons

These icons exist as **files** rather than inline `<svg>` on purpose.

The feature-card and list icons used to be inline `<svg>` hardcoded in
`front-page.php`. When that page's copy was moved into editable page content, the
SVG markup went with it — and WordPress deleted it. `wp_kses_post()` strips
`<svg>` from `post_content` for any user without the `unfiltered_html`
capability, so the icons disappeared the next time somebody saved the page in
wp-admin, leaving the empty 48px wells behind.

`<img>` is allowed markup, so referencing these files survives an editor save.
Reference them from page content like this:

```html
<img src="/wp-content/themes/drive-assure/assets/icons/icon-car.svg"
     alt="" width="24" height="24" style="display:block">
```

Use `alt=""` — these are decorative; the adjacent heading carries the meaning.
Size with the `width`/`height` attributes; the files scale cleanly.

## Why the colour is baked in

An `<img>` renders in its own document context and cannot inherit
`currentColor` from the page. Each file therefore carries an explicit stroke,
matching the colour the icon inherited when it was inline:

| File | Stroke | Where it was used |
| --- | --- | --- |
| `icon-check-accent.svg` | `#9179F2` | checkmarks, 4 uses @16px |
| `icon-check-primary.svg` | `#613DE9` | checkmarks, 3 uses @20px + 1 @32px |
| `icon-badge-check.svg` | `#613DE9` | circle-check @22px |
| `icon-car.svg` | `#613DE9` | card 01 · Roadside @24px |
| `icon-dollar.svg` | `#613DE9` | card 02 · Everyday savings @24px |
| `icon-lock.svg` | `#613DE9` | card 03 · Document vault @24px |
| `icon-rotate-ccw.svg` | `#613DE9` | card 04 · Return-to-dealer @24px |
| `icon-arrow-right.svg` | `#9179F2` | inline arrow @24px |
| `icon-linkedin.svg` | `#613DE9` | leadership card link @18px |
| `icon-arrow-up-right.svg` | `#FFFFFF` | legal hero, on the dark band @16px |

If the brand palette changes, these stroke values must be updated by hand — they
are not driven by `style.css`.

## Do not "fix" this by granting `unfiltered_html`

It would let inline SVG survive, but SVG can carry `<script>`, event handlers and
`<foreignObject>`, so it would hand stored-XSS capability to everyone who can
edit a page. Not a trade worth making for decorative icons.

Icons recovered from `1ab7bbc:driveassure/wordpress/wp-content/themes/drive-assure/front-page.php`.
Arrow-left (`page-legal.php`) is deliberately absent: it still lives in the
template and never passes through KSES.
