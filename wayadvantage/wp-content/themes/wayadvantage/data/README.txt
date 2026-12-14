Read by `wp wayadvantage seed` (Tools -> Way Advantage content), once, at import time.
Nothing here is loaded on the front end.

legal-terms.html    Terms of Service body    -> "Terms of service" page content
legal-privacy.html  Privacy Policy body      -> "Privacy policy" page content
legal-cookies.html  Cookie Policy body       -> "Cookie policy" page content

Each file is an HTML fragment (h2/p only) that becomes the page body on a FRESH install.
The seeder fills a legal page only when its body is still empty, so editing a policy in
the dashboard is never overwritten - not even by `wp wayadvantage seed --force`.
Edit these files only to change what a brand-new install starts with.

Developer portal (WB-1412) - read by `wp wayadvantage sync-design` (Tools -> WayAdvantage
content -> Create drafts), not by the seeder. It creates the /developer pages as DRAFTS,
only where no page exists at that path:

developer/memberships-onboarding.html  -> /developer/memberships/onboarding page body (guides)
openapi/memberships-onboarding.json    -> that page's "OpenAPI spec" field (the reference)

Car wash (WB-1458) - guide-only pages, no OpenAPI spec yet:
developer/memberships-car-wash.html            -> /developer/memberships/car-wash
developer/memberships-car-wash-iframe.html     -> /developer/memberships/car-wash-iframe
developer/transactional-car-wash.html          -> /developer/transactional/car-wash
developer/transactional-car-wash-iframe.html   -> /developer/transactional/car-wash-iframe

Source: "Way Advantage Benefits Onboarding APIs" v1.0.0 (PDF), retitled Memberships
Onboarding. Sample emails and phone numbers are fictional (example.com, 555-01xx). Once a
page exists, edit it in the dashboard - engineering's own spec export replaces the JSON.
