# WayAdvantage — WordPress theme

A classic WordPress theme for the WayAdvantage marketing site: home, Embedded API, and the three legal pages.

**The rule this theme is built to:** no copy, price, phone number, email address, image path, menu item or form ID is written into a PHP template. Everything a marketer might want to change is an ACF field, a nav menu, or the page content. If you find a hardcoded string in a template, that is a bug — report it.

---

## 1. Install

1. Copy the `wayadvantage/` folder into `wp-content/themes/`.
2. **Plugins → Add New**, install and activate:
   - **Advanced Custom Fields PRO** — required. The page content lives in ACF fields. Pro is needed for the repeaters and the options page.
   - **Polylang** or **WPML** — only if you need the Spanish site. Optional; the language switcher hides itself when neither is active.
3. **Appearance → Themes → activate "WayAdvantage"**.
4. **Tools → WayAdvantage setup → Import starter content.**

Step 4 does all of the following, and is safe to re-run:

- imports the launch images and both videos into the Media Library
- creates the five pages and assigns each its page template
- fills in every field with the launch copy
- builds the header, footer and legal menus and assigns them to their locations
- sets **Home** as the front page

Leave *"Overwrite content that editors have already changed"* unchecked on any re-run — it then only fills fields that are still empty.

After importing, go to **Settings → Permalinks** and click Save once, so the page URLs resolve.

---

## 2. What you must configure from the dashboard before launch

These have placeholder or empty values on a fresh install. Nothing below is editable in code — it is all dashboard-only.

### Site Settings → Integrations  *(required)*

| Field | Why | Current default |
| --- | --- | --- |
| HubSpot portal ID | All form types | `244193529` |
| HubSpot form GUID | All form types | `d5b444a0-2484-43ed-962d-96b5d500c4f8` — the Drive Assure "Book a demo" form, **still shared with Drive Assure** |
| HubSpot data region | Must match the portal | `na2` — from the portal's embed snippet (`data-region="na2"`) |
| Email sign-up: HubSpot form GUID (Footer section) | The footer's email sign-up (WB-1430) | `5342fa91-5626-483f-9582-935882c69820` — the email sign-up form, **shared with Auto Benefits and Drive Assure**. Clear it to hide the sign-up. |
| Extra HubSpot fields | Only if the target form marks fields required | **empty** — add as JSON once the form owner confirms which are required |
| Amplitude API key | Analytics | **empty — events only queue in the console until you set it** |
| Google Tag Manager container ID | Marketing tags (WB-1307) | `GTM-538CVXV5`. Type `none` to switch GTM off. A `WA_GTM_ID` constant or env var overrides it. |

The portal ID, form GUID and region ship as working defaults and can be overridden per environment without a database write — a `wp-config.php` constant or an environment variable of the same name wins over the Customizer:

```php
define( 'WA_HUBSPOT_PORTAL_ID', '...' );
define( 'WA_HUBSPOT_FORM_ID',   '...' );  // point QA at a test form
define( 'WA_HUBSPOT_REGION',    'na2' );
define( 'WA_HUBSPOT_SIGNUP_FORM_ID', '...' );  // the footer's email sign-up form
```

None of them is a secret — HubSpot's embed snippet puts all of them in public page source. A private-app token would be, and does not belong in either place.

Known issue carried over from the static build: the current HubSpot form requires `address` and `drive_assure_lead_form`, which the site does not genuinely collect, and HubSpot silently discards submissions from free/blocklisted email domains. Ask the portal owner for a dedicated WayAdvantage form and swap the GUID here — no code change.

### Site Settings → Contact details  *(required)*

Phone number, `tel:` link, sales email, technical-support email. These appear in the contact band and the Embedded API page.

### Site Settings → Header / Footer

Logo, wordmark, sign-in link, header button, footer tagline, footer column headings, copyright line, language-switcher toggle.

### Site Settings → Cookie consent  *(review with legal)*

Banner text, all three button labels, the preferences-dialog title and intro, the do-not-sell label, and the five cookie categories (label, count, description, always-on, on-by-default). Also the local-storage key and how long a choice is remembered.

The counts shipped — Essential (5), Performance (7), Analytics (9), Advertising (12), Social (4) — came from the previous site. **Have someone confirm them against the cookies this install actually sets.**

**GTM and consent (WB-1307).** GTM loads on every page, but behind Google Consent Mode v2: every signal starts *denied* (security excepted) and the banner's choices grant them per category.

| Banner category | Consent Mode signals |
| --- | --- |
| Analytics | `analytics_storage` |
| Advertising | `ad_storage`, `ad_user_data`, `ad_personalization` |
| Performance | `functionality_storage`, `personalization_storage` |

- **"Do not sell or share"** and the browser's **Global Privacy Control** keep the three ad signals denied whatever else is chosen.
- **Each choice** also pushes a `wa_consent_update` event for GTM triggers.
- **Google tags** honour consent on their own. **Every other tag** in the container needs a consent check in GTM (Additional Consent Checks), or it fires regardless.
- **If the cookie notice is switched off**, no defaults are set at all.

### Site Settings → Lead form copy

Sending label, success, validation and failure messages.

---

## 3. Pages, templates and field groups

Create nothing by hand — the importer does it. This is the map for later reference.

| Page | Slug | Page template | Field group |
| --- | --- | --- | --- |
| Home | `home` | WayAdvantage — Home | *Home page content* (9 tabs) |
| Embedded API | `embedded-api` | WayAdvantage — Embedded API | *Embedded API page content* (5 tabs) |
| Terms of Service | `terms-of-service` | WayAdvantage — Legal document | *Legal page framing* |
| Privacy Policy | `privacy-policy` | WayAdvantage — Legal document | *Legal page framing* |
| Cookie Policy | `cookie-policy` | WayAdvantage — Legal document | *Legal page framing* |

A field group only appears when the page's template is set. If a page looks empty in the editor, check **Page Attributes → Template** first.

**Legal pages** are deliberately different: the document body is ordinary page content in the block editor, so legal can paste a new version without a developer. Only the eyebrow, H1 and the "last updated" line are ACF.

### Home page tabs

1. **Hero — business** — eyebrow, heading, body, delivery chips, both buttons, the three-stat strip
2. **Hero — drivers** — heading, body, sign-in card (title, body, both placeholders, button label + destination, hint), benefit chips, trust line
3. **Partner marquee** — show/hide, label, partner list
4. **Industries** — section header plus a repeater of industry tabs (see below)
5. **Membership catalog** — both panels: icon, title, body, benefit list
6. **How it ships** — the three delivery options, each with bullets, optional link and a timeline note
7. **Consumer side** — copy, service cards, the whole phone mock-up (every label in it), and the two callouts
8. **Testimonials** — repeater with logo, quote, portrait, name, role, source; plus the closing dark card
9. **Press** — show/hide, eyebrow, outlet list (name, or a logo image)
10. **Contact** — heading, body, bullets, **form type**, all field labels and placeholders, business-type list

### Industries repeater

Adding a row adds a tab. Order in the repeater is the order on the page. Each row holds: tab label, heading, body, package list, two buttons, a visual image (+ a "crop to fill" switch), the outcome panel (headline figure, supporting line, stats), a quote with optional logo, and an optional video.

Shipped order: Insurance Carriers · Preferred Insurance Agencies · Insurance Non-Standard MGAs · Non-Standard Insurance Agencies.

**Video per industry:** upload a file *or* paste an embed URL, plus a poster image, title, caption and play-link label. Leave both the file and the URL empty and the video card disappears. Carriers ships with the Hurricane Parking video; Non-Standard MGAs with the Bridger partnership video.

> The Bridger MP4 is a 360p YouTube rip (640×360). Replace it with the master file from SharePoint before launch — **Media Library → upload → re-pick it in the industry row.**

### Contact form — three options

Set **Appearance → Customize → Lead form → Form type**. The theme form and the HubSpot embed both need the portal ID and form GUID; the shortcode option does not.

- **Theme form** (default) — the styled form in the screenshot. Posts to `admin-ajax.php`, and the server forwards to HubSpot, so the IDs never appear in the page source and the nonce blocks drive-by spam. Every submission is also saved under **Leads**, so a CRM outage cannot lose one.
- **HubSpot embed** — loads `js-na2.hsforms.net/forms/embed/244193529.js` and lets HubSpot render its own form into a `.hs-form-frame` div: exactly the snippet HubSpot generates. Trade-offs: the IDs become public (true of any HubSpot embed), submissions go straight to HubSpot with no local copy and no rate limit, and if an ad blocker blocks the script the theme form is restored automatically. Turn on HubSpot's own spam protection for this form. If it renders inside HubSpot's iframe, theme CSS cannot reach in — style it in HubSpot's form editor.
- **Shortcode** — paste a Gravity Forms / WPForms / HubSpot block shortcode into **Form shortcode**.

**Load the HubSpot embed only after cookie consent** (same section, off by default) holds their script back until the visitor accepts analytics cookies, and shows the theme form in the meantime so a lead is still captured. HubSpot sets `hubspotutk`, so confirm the setting with legal before launch.

### Footer email sign-up (WB-1430)

Every page's footer has an email sign-up above the copyright row: HubSpot's embed of the form set under **Appearance → Customize → Footer → Email sign-up: HubSpot form GUID**, with the heading and text beside it. It uses the portal and region from the Lead form section and loads the same script as the contact form's embed, only once the footer is near the viewport. Clear the GUID to take the sign-up off every page. The consent setting above applies to it too: with it on, the sign-up shows a **Load it** button until the visitor accepts analytics cookies. If HubSpot's script is blocked, the sign-up hides itself. Submissions go straight to HubSpot (no copy under **Leads**). Style the form itself in HubSpot's form editor.

**Leads** (left sidebar) is read-only by design. The **HubSpot** column shows whether each lead reached the CRM; on a rejection it prints HubSpot's own reason, also stored as `wa_crm_error` on the record.

---

## 4. Menus

**Appearance → Menus.** Six locations, all built by the importer:

| Location | Where it shows |
| --- | --- |
| Header — primary navigation | Header (in the hero bar on the home page). Below 1100px it moves into the burger menu on every page, home included; an item's child items show there as quick links (e.g. Blogs / Case studies / White papers under Resources). |
| Footer — column 1 / 2 / 3 | The three footer link columns. A column with no menu assigned disappears entirely. |
| Footer — legal bar | Bottom bar beside the copyright. |
| Legal pages — sidebar | The document switcher on the legal pages. |

Column *headings* are in Site Settings → Footer; the *links* are the menus. The "Cookie preferences" button in the footer bar is not a menu item — it is the label field in Site Settings → Cookie consent, and it opens the preferences dialog.

### Resources (WB-1207)

The Resources hub is all dashboard content:

| What | Where |
| --- | --- |
| Hero, "All" tab label, featured resource, cards per page, back link, related heading, bottom banner | The **Resources** page (template "Resources"), in the "Resources page" box |
| Each blog / case study / white paper | **Resources** in the admin menu. Card summary = Excerpt, card image = Featured image, type = Resource type. Case-study panel and white paper download are in "Resource details". |
| Tabs | **Resources → Resource types**. Name = tab label, plus a card label and card link text per type. A new type becomes a new tab. |
| Card industry tag | **Resources → Industries** |
| Nav and footer links | **Appearance → Menus**: add the Resources page to "Header" and "Footer - Company"; add custom links `/resources/?type=blog` etc. as its children for the burger quick links |

Single resources live at `/resources/<type-slug>/<post-slug>/`. "Create drafts" (Tools → WayAdvantage content, or `wp wayadvantage sync-design`) adds the Resources page, the three types and the insurance resources from way.com/business as drafts, without touching anything that exists. The article bodies still have to be moved in; each draft's "Original URL" records its source.

### About us (WB-1461)

The **About us** page (`/about/`, template "About us") introduces Way Advantage and the team.

| What | Where |
| --- | --- |
| Eyebrow, heading, intro, team heading, bottom banner | The **About us** page, in the "About us page" box. In the intro, a blank line starts a new paragraph. |
| Each person | **Team** in the admin menu. Name = title, short bio = the main editor (plain text), job title = "Job title", photo = Featured image (square, at least 480 px; it's shown as a circle). Order = position on the page. A person without a photo shows their initials. |
| Footer link | **Appearance → Menus → Footer - Company** ("About us", added by the deploy) |

The page, the eight people and the footer link are created once by the deploy (`inc/company-pages-update.php`, with the Careers page; `wp wayadvantage company-pages --dry-run` shows what it would do). Nothing that already exists is changed. Team photos ship in `assets/seed/` (`team-*.jpg`) and go into the Media Library like the launch images, so `restore-media` brings the files back after a redeploy. `wp-content/uploads` may not survive a redeploy, which is why the entrypoint runs `restore-media` at every boot, and that command only restores files from `assets/seed/`. So a photo uploaded only in the dashboard can disappear after a deploy: add new photos to `assets/seed/` the same way.

### Careers (WB-1462)

The **Careers** page (`/careers/`, template "Careers") lists the open roles.

| What | Where |
| --- | --- |
| Eyebrow, heading, intro, roles heading, "no open roles" message, careers email, bottom banner | The **Careers** page, in the "Careers page" box |
| Each role | **Job openings** in the admin menu. Title = role, full description = the main editor (shown behind "Role details"), plus team, location, type and a one-line summary. Order = position on the page. To take a role down, draft or trash it. |
| Apply | Each role's "Apply" emails the careers address with the role in the subject, unless the role has its own Apply link (e.g. a job board). |
| Footer link | **Appearance → Menus → Footer - Company** ("Careers", after "About us", added by the deploy) |

The page, the first role and the footer link are created once by the same deploy step as About us.

---

## 5. Spanish (EN/ES)

The static build carried a JS translation dictionary. That is gone — WordPress should own translations.

With **Polylang** (or WPML):

1. Add English and Spanish under the plugin's languages screen.
2. Set English as default.
3. For each of the five pages, use the plugin's "add translation" (**+**) button. ACF values are per-translation, so the Spanish page gets its own copy of every field — translate them in the editor.
4. Duplicate the menus for Spanish and assign them to the same locations in the Spanish language.
5. Translate the Site Settings strings via the plugin's string-translation screen (Polylang) or by registering them (WPML).

The header switcher appears automatically once a second language exists, and hides itself if you deactivate the plugin. Turn it off explicitly in **Site Settings → Header → Show language switcher**.

The previously translated Spanish copy is preserved in `design-source/WayAdvantage.dc.html` (the `ES` object) if you want to reuse it rather than re-translate.

---

## 6. Icons

Icon fields take a [lucide.dev](https://lucide.dev) icon name — `life-buoy`, `shield-check`, `wrench`, `wallet`, `fuel`, `zap`, `gauge`, `cloud-lightning`. Icons are drawn client-side from the CDN. Type a name that does not exist and nothing renders — no error, just a gap.

Per the design system, ship Way's own SVG exports eventually; lucide is the stand-in.

---

## 7. Theme structure

```
wayadvantage/
├── style.css                      theme header + all site CSS (design tokens at the top)
├── functions.php                  setup, menus, assets, lead endpoint, Leads CPT
├── header.php  footer.php  index.php  page.php
├── page-templates/
│   ├── template-home.php          loops the nine home sections in order
│   ├── template-embedded-api.php
│   └── template-legal.php
├── template-parts/
│   ├── home/{hero,marquee,industries,catalog,deliver,consumer,voices,press,contact}.php
│   └── cookie-consent.php
├── inc/
│   ├── helpers.php                wa_f / wa_opt / wa_rows / wa_icon / wa_button / wa_image
│   ├── acf-builder.php            terse field builders + key stamping
│   ├── acf-options.php            Site Settings
│   ├── acf-home.php  acf-embedded-api.php  acf-legal.php
│   └── importer.php               Tools → WayAdvantage setup
├── assets/js/site.js              tabs, video, lead form, consent, analytics
├── assets/img/                    launch media, imported into the Library on setup
└── data/
    ├── defaults.json              seed content — read by the importer only, never at runtime
    └── legal-{terms,privacy,cookies}.html
```

Field groups are registered in code (`acf_add_local_field_group`) so a fresh environment has every field the templates read, and the groups cannot drift between staging and production. **Do not export them to the database from the ACF UI** — edit `inc/acf-*.php` instead, or the two will fight.

Adding a home section: new partial in `template-parts/home/`, add its slug to the array in `template-home.php`, add its fields under a new `wa_tab()` in `acf-home.php`.

---

## 8. Deploying

The theme is a plain folder — no build step, no npm, no compiled assets. Copy it, activate it, done. For Docker/Jenkins, bake `wp-content/themes/wayadvantage/` into the image or mount it; the only runtime requirements are WordPress 6.4+, PHP 8.0+ and ACF Pro.

Outbound network calls at runtime: Google Fonts, the lucide CDN, and `api-na2.hsforms.com` on theme-form submit, plus `js-na2.hsforms.net` when the HubSpot embed form type is selected (both hosts follow the region setting). If the environment blocks external requests, self-host the fonts and lucide and update the two `wp_enqueue_*` calls in `functions.php`.

---

## 9. What is *not* in this theme

- **Member sign-in.** The sign-in card on the driver hero is a marketing prompt — the fields are decorative and the button is a link you point at the real portal (**Hero — drivers → Where the sign-in button goes**). No authentication happens on the marketing site.
- **Live benefit data.** The phone mock-up is illustrative content, not an app preview wired to anything.
- **The static site.** `../wayadvantage-web/site/` is the previous HTML build. It is not needed by this theme; keep it only as a visual reference.
