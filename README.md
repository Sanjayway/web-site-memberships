# web-site-drive-assure

WordPress marketing sites, each built and deployed as a self-contained Docker image:

- `driveassure/` — Drive Assure
- `autobenefits/` — AutoBenefits

Each site's Docker image is rebuilt from scratch on every deploy: WordPress core, the theme,
and `wp-content/` are copied in from whatever is committed in that site's directory (see
`Dockerfile` / `.dockerignore` per site). The database is external and persists across
deploys — the entrypoint never runs `wp core install` against an existing DB — so plugin
*settings* and *activation state* already survive redeploys. Plugin *code* does not: anything
installed only through the running container's filesystem (e.g. via wp-admin's plugin
installer) is gone the next time the image is rebuilt.

## Installing a plugin without losing it on the next deploy

No volumes are used for `wp-content/plugins` — plugin code is committed to git instead, the
same way the theme is:

1. Run the site locally against a real (dev) database:
   ```
   cd driveassure   # or autobenefits
   cp .env.example .env   # fill in a dev DB's DB_HOST/DB_NAME/DB_USER/DB_PASSWORD
   docker compose up --build
   ```
2. Install and configure the plugin as usual — via wp-admin at `http://localhost:8080`, or
   `wp plugin install <slug> --activate` inside the container.
3. Commit the plugin's code:
   ```
   git add driveassure/wp-content/plugins/<slug>
   git commit -m "driveassure: add <slug> plugin"
   ```
4. Push. The next build's `docker build` copies `wp-content/plugins/<slug>` into the image
   (already covered by the site's `.dockerignore` allowlist — nothing else to configure), and
   the plugin's settings — written to the external DB when you configured it in step 2 — are
   already there waiting for it.

Updating a plugin follows the same loop: update it locally, commit the diff, push.

This only covers plugin *code*. Anything that writes user-generated files at runtime (media
library uploads, plugin-generated caches, etc.) is a different problem — those aren't
code-review-able commits, and belong on persistent/object storage, not in git.

## WordPress keys and salts (WB-1215, WB-1368, WB-1369)

Each site's `wp-config.php` reads the eight WordPress keys and salts from environment variables of the same name, the same way it reads `DB_*`. The eight are `AUTH_KEY`, `SECURE_AUTH_KEY`, `LOGGED_IN_KEY`, `NONCE_KEY`, `AUTH_SALT`, `SECURE_AUTH_SALT`, `LOGGED_IN_SALT` and `NONCE_SALT`. None are committed.

- **They fail closed.** If one is missing, shorter than 32 characters or the same as another, the container stops at boot with `[entrypoint] <NAME> is not set or shorter than 32 characters` or `[entrypoint] <NAME> is the same as another key`, and any request gets a 500 "Site configuration error.". The log names the variable and never prints its value. Otherwise WordPress would quietly fall back to salts it keeps in the database.
- **In production** they come from each Swarm service's environment (`memberships_autobenefits`, `memberships_driveassure`, `memberships_wayadvantage`; stack file and Ansible playbook paths are in each `Jenkinsfile`). That environment is filled from the approved secret store. Every site has its own eight values.
- **For a local run,** see the site's `.env.example`.
- **To generate values,** run `openssl rand -base64 48` once per variable. Don't use the WordPress.org generator: its `$` and quote characters break `.env` files, and `docker stack deploy` interpolates `$`.
- **Rotating them logs every user of that site out,** because login cookies and nonces are signed with them. Passwords and password-reset links keep working. To rotate:
  1. Put eight new values in the secret store.
  2. Update the service's environment.
  3. Redeploy. No image rebuild is needed.

## Google Tag Manager (WB-1307)

Each site loads its own GTM container. The ID resolves in this order, so it can change without a deploy:
1. A wp-config.php constant.
2. An environment variable of the same name.
3. Appearance → Customize.
4. The built-in default.

Set any of them to `none` to switch GTM off.

| Site | Default | Constant / env var | Customizer |
| --- | --- | --- | --- |
| wayadvantage.com | `GTM-538CVXV5` | `WA_GTM_ID` | Site Settings → Analytics and cookie notice |
| driveassure.com | `GTM-KVJ4XFXB` | `DRIVE_ASSURE_GTM_ID` | Google Tag Manager |
| autobenefits.com | `GTM-KJLNNH3J` | `AUTOBENEFITS_GTM_ID` | Google Tag Manager |

All three sites put GTM behind a cookie notice using **Google Consent Mode v2**. Google tags honour it on their own; **every non-Google tag needs a consent check in GTM**.

**Defaults by region (WB-1317):** two `consent default` commands run before `gtm.js` loads.
- **Opt-in regions** (EEA, UK, Switzerland): every signal starts *denied*, and the visitor's Accept grants it.
- **Everywhere else, India included:** signals start *granted*, and the visitor's Reject denies them. Global Privacy Control still keeps advertising denied.
- Google picks the default by the visitor's location, and a saved choice overrides both.
- The list is `wa_gtm_opt_in_regions()` / `drive_assure_consent_opt_in_regions()` / `autobenefits_consent_opt_in_regions()` (each filterable). **Legal owns it**, and the banner wording and cookie policies must match it.


- **wayadvantage.com:** uses its existing cookie notice (see `wayadvantage/README.md`).
- **Drive Assure and AutoBenefits:** have their own notice (Accept all / Reject all / Manage) with two choices.
  - Analytics → `analytics_storage`.
  - Advertising → `ad_storage`, `ad_user_data`, `ad_personalization`, `personalization_storage`.
  - Essential and functional storage are always on.
  - Global Privacy Control keeps advertising denied.
  - The choice is kept for a year; the footer's "Cookie preferences" link reopens it.
  - Each choice pushes a `cookie_consent_update` event.
  - All wording is in **Appearance → Customize → Cookie notice**.
- **Drive Assure's privacy policy:** since WB-1307 (`15d546b`) it discloses that Drive Assure shares data for cross-context behavioral advertising, and the footer's "Do Not Sell My Information" link is the opt-out.

## Drive Assure and AutoBenefits: menus and Resources (WB-1308)

**Menus.** The header nav and footer links on these two sites are WordPress menus (**Appearance → Menus**). Each place has its own menu location:

| Location | Where it shows |
| --- | --- |
| Header - Home page | Top nav on the home page |
| Header - Partners page | Top nav on Partners / "Who it's for" |
| Header - Company page | Top nav on Company |
| Header - Trust and Legal page | Top nav on Trust & Legal |
| Header - Resources pages | Top nav on `/resources/` and every resource |
| Footer - Home page, Company column | The "Company" column in the home page footer |
| Footer - Partners, Company, Legal and Resources pages | The link row in the slim footer on those pages |

- **Pre-filled menus:** on the first page load after deploy, each location gets a menu with the links the template used to have, plus **Resources**.
- **Existing menus are kept:** a location that already has a menu is left alone.
- **Unassigned locations:** the template falls back to its original links.
- **Top level only:** only top-level items show.
- **Resources stays hidden until its page is published:** a menu item that points at an unpublished page is hidden.
- **Styling:** each link keeps the template's own style.

**Resources.** This works the same as on wayadvantage.com.
- **Articles:** go under **Resources** in wp-admin. The card summary is the Excerpt and the card image is the Featured image. The case-study panel and the white paper download are in "Resource details".
- **Tabs:** come from **Resources → Resource types** (Blogs / Case studies / White papers are created on deploy). The term name is the tab label; each type also has a card label and card link text.
- **The `/resources/` page:** a draft Page using the "<Brand> - Resources" template. Its hero, featured pick, empty message, back link, related heading and bottom banner are in its "Resources page" box. **Publish it to switch the Resources tab on.**
- **Addresses:** single resources live at `/resources/<type-slug>/<post-slug>/`.

## Drive Assure: search tags and hardening (site audit, 2026-11-24)

**Search and social tags** (`inc/seo.php`). Every page now prints a meta description, Open Graph tags, a Twitter card and, on the home page, Organization JSON-LD.
- **Description:** the page's or resource's **Excerpt** if it has one, otherwise the theme's default for that template. Pages now have an Excerpt box in wp-admin.
- **Home title:** `Drive Assure – <Tagline>` from **Settings → General → Tagline**, or a built-in tagline when that is empty.
- **Share image:** the Featured image, otherwise the Site Icon.
- **Off switch:** an SEO plugin can turn all of this off with `add_filter( 'drive_assure_seo_tags', '__return_false' )`.

**Hardening** (`inc/hardening.php`).
- **Usernames are no longer public:** the users sitemap is off, `/wp-json/wp/v2/users` answers only signed-in editors, and author archives (`/author/<slug>/`, `?author=N`) return 404. Filter: `drive_assure_hide_users`.
- **Removed:** the WordPress version tag in the page head and the `X-Powered-By` PHP header.
- **Security headers:** `X-Content-Type-Options`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy` and `Permissions-Policy` are sent. Filter: `drive_assure_security_headers` (return `array()` to send none).
- **Not shipped any more:** `readme.html` is out of the image (`.dockerignore`).
- **HSTS** belongs in Cloudflare, under change control, not here.

**Trust & Legal page.**
- **Phones:** the template no longer forces a 1160px width. The page body in the database is the original inline-styled markup, so its phone layout is in `style.css` under "Trust & Legal on phones".
- **"Book a demo" link:** the link in Contact had PHP in its address and went to `/%3C`. `inc/legal-link-update.php` fixes it once on deploy and keeps a revision, so **Pages → Revisions** undoes it. To check first, run `wp drive_assure legal-link-update --dry-run`.
