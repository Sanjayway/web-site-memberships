# WayAdvantage WordPress theme — how to get this into a PR

This folder is a deliverable, not a git checkout. Nothing here has been committed.
Below is everything engineering needs to land it on `Way-com/web-site-memberships`.

---

## 1. What's in this folder

| Path | What it is |
| --- | --- |
| `wayadvantage/` | The WordPress theme itself — templates, ACF field groups, seed data, assets |
| `docker/entrypoint.sh`, `docker/wait-for-db.php` | Container boot + DB wait, patterned after `driveassure/docker/` |
| `Dockerfile`, `docker-compose.yml`, `swarm-stack.yml`, `Jenkinsfile` | Build + deploy, patterned after the existing `driveassure/` service |
| `.env.example` | Required env vars (DB creds, WP salts, site URL) |
| `.htaccess`, `.dockerignore` | Standard WP rewrite rules / build exclusions |
| `README.md` | Post-install dashboard setup — read this before configuring the site |
| `PR.md` | This file |

The theme is WordPress-core only in structure but **requires ACF** (see README).

---

## 2. Where it goes in the repo

The existing `wayadvantage/` directory in the repo is a static nginx service.
This replaces that delivery model. Two options — pick one and say which in the PR:

**Option A — replace the static service (recommended)**
```
wayadvantage/                          ← this folder's contents, replacing the static build
wayadvantage/wp-content/themes/wayadvantage/   ← the theme
```

**Option B — new service alongside, decide later**
```
wayadvantage-wp/                       ← this folder's contents, untouched
```

Option B is lower risk if the static site is already pointed at a domain.

---

## 3. Commands

From the root of your clone of `Way-com/web-site-memberships`:

```bash
git checkout master
git pull
git checkout -b feat/wayadvantage-wordpress-theme

# --- Option A: replace the static service ---
git rm -r --cached wayadvantage
rm -rf wayadvantage
mkdir -p wayadvantage/wp-content/themes
cp -R /path/to/download/wayadvantage-wp/wayadvantage \
      wayadvantage/wp-content/themes/wayadvantage
cp -R /path/to/download/wayadvantage-wp/docker \
      /path/to/download/wayadvantage-wp/Dockerfile \
      /path/to/download/wayadvantage-wp/docker-compose.yml \
      /path/to/download/wayadvantage-wp/swarm-stack.yml \
      /path/to/download/wayadvantage-wp/Jenkinsfile \
      /path/to/download/wayadvantage-wp/.env.example \
      /path/to/download/wayadvantage-wp/.htaccess \
      /path/to/download/wayadvantage-wp/.dockerignore \
      /path/to/download/wayadvantage-wp/README.md \
      wayadvantage/

# --- Option B: new directory ---
cp -R /path/to/download/wayadvantage-wp ./wayadvantage-wp

git add -A
git commit -F - <<'MSG'
feat(wayadvantage): dashboard-editable WordPress theme

Replaces the hardcoded static WayAdvantage marketing site with a WordPress
theme where all content is editable from the dashboard.

- No copy, price, image, phone number or form ID lives in a PHP template
- Home page composed of 9 ACF field groups (hero, 4 industry tabs, packages,
  stats, testimonials, marquee, consumer section, contact form, press links);
  industries and packages are repeaters so editors add/remove items
- Header and footer nav driven by registered nav menus, not hardcoded lists
- Legal pages (Terms, Privacy, Cookie Policy) use the block editor so legal
  can paste revised text directly
- One-click setup: Tools > WayAdvantage setup imports media, creates the five
  pages with their templates, seeds every field, builds the nav menus and
  sets the front page
- Polylang-compatible for EN/ES; existing Spanish copy preserved as seed data
- Docker/Jenkins config patterned after the driveassure service

Requires Advanced Custom Fields. See README.md for post-install configuration.
MSG

git push -u origin feat/wayadvantage-wordpress-theme
```

Then open the PR from the "Compare & pull request" banner GitHub shows, using
the description below.

---

## 4. PR description (paste as-is)

**Title:** `feat(wayadvantage): dashboard-editable WordPress theme`

### What this does

Converts the WayAdvantage marketing site from a hardcoded static build into a
WordPress theme where **every piece of content is editable from the dashboard**.

This addresses the review feedback that none of the content was editable —
most of it was hardcoded directly in the page-template PHP.

### Editable from the dashboard

- Header menu and footer (link columns, legal links, contact details, copyright)
- Hero: headline, sub-copy, image, CTA label + URL
- All four industry tabs, as an ACF repeater
- Package list, stats, testimonials, logo marquee — all repeaters
- Consumer section, contact form section, press links
- Terms / Privacy / Cookie Policy via the block editor
- HubSpot portal ID + form GUID, Amplitude key — stored as options, not literals
- All images via the Media Library

### Setup

`Tools → WayAdvantage setup` runs a one-click importer: media, pages,
templates, seed content, six nav menus (EN/ES), front page. `README.md`
documents the full post-install checklist.

### Needs real values before launch

- HubSpot form GUID
- Amplitude API key
- Contact phone / email
- Cookie-category counts on the cookie policy

### Known gap

The Bridger video in the Non-Standard MGA section is a 360p proxy. The master
file should be swapped in via the Media Library — original is on SharePoint.

### Deployment note

The repo's existing `wayadvantage/` is a static nginx service. This is an
alternative delivery for the same content — decide which one the domain points
at before merging. See section 2 above for the two directory layouts.
