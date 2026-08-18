# DynaByte website

Static-content site built in plain PHP/HTML/CSS/JS — no build step, no framework, no database. Content comes straight from the DynaByte 2026 Company Profile.

## Running it locally

Needs PHP (8.x recommended) on your machine. From this folder:

```
php -S localhost:8000
```

Then open `http://localhost:8000` in a browser. No installation, no `composer`/`npm` step — every page is a plain `.php` file that runs as-is.

## Structure

```
index.php                     Home
about.php                     About DynaByte
solutions.php                 Solutions hub (two pillars)
solutions/secure-identity.php Pillar 1 — Secure Digital Identity & Critical Infrastructure
solutions/smart-water.php     Pillar 2 — Smart Water Management
partners.php                  Strategic Partnerships
projects.php                  Projects & Footprint
contact.php                   Contact + consultation-request form
contact-handler.php           Processes the contact form (see below)
config.php                    Site-wide constants: phone, email, address
includes/header.php           Shared <head> + nav, included by every page
includes/footer.php           Shared footer + closing tags
assets/css/style.css          All styling
assets/js/main.js             Mobile nav, dropdown, contact-form submission
assets/fonts/                 Self-hosted IBM Plex Sans/Serif/Mono (no external font requests)
assets/img/                   Logo + favicons, extracted from the company profile PDF
```

Every page sets `$base` (`''` at the root, `'../'` inside `/solutions`) and a few
variables, then includes `header.php`/`footer.php` — that's the whole templating
system. To add a page, copy an existing one, change the `$page_title`/`$active`
values, and add it to the nav arrays in `includes/header.php` and `includes/footer.php`.

## Editing content

- **Contact details** (phone, email, address): edit `config.php` once — it updates the header, footer, and contact page everywhere.
- **Page copy**: edit the relevant `.php` file directly; it's plain HTML with a few PHP `<?= ?>` echoes.
- **Colours/type**: `assets/css/style.css` — CSS custom properties at the top (`--navy`, `--accent`, `--water`, etc.) drive the whole palette. `--accent` (copper) marks the Secure Identity pillar and primary buttons; `--water` (teal) marks the Smart Water pillar.

## Contact form

`contact.php` posts to `contact-handler.php` via `fetch()`. On submit it:

1. Rejects the request if a hidden honeypot field is filled in (basic spam filter).
2. Validates name / organisation / email / message are present.
3. Logs every enquiry to `enquiries.log` in the site root (not publicly reachable — blocked by `.htaccess`).
4. Attempts to email `CONTACT_RECIPIENT` (set in `config.php`) via PHP's `mail()`.

**Before going live**, confirm the production host has a working mail transport —
most shared/cPanel hosting does out of the box; `php -S` locally usually does not.
If `mail()` isn't reliable on your host, swap it for SMTP (e.g. PHPMailer) inside
`contact-handler.php` — enquiries keep landing in `enquiries.log` either way, so
nothing is lost while that's being set up.

## Before this goes live — sign-off checklist

Carried over from the site-planning brief; these are content/permission questions
for DynaByte, not code changes:

1. **Vlatacom sign-off** — confirm what can be said publicly about the technical partnership, and whether their name/logo may appear (currently named in text only, no logo used).
2. **Leeroy Systems framing** — `projects.php` states DynaByte as *subcontractor* on that rollout, matching the company profile exactly. Confirm DynaByte and Leeroy Systems are both comfortable with this being public.
3. **Footprint currency** — the Francistown/Gaborone/Palapye project descriptions should be reconfirmed as current before publishing; "pilot project" language ages quickly.
4. **Careers / Insights pages** — deliberately not built. Add `careers.php` only once there are real open roles; add a news/insights section only once someone is assigned to keep it updated. An empty or stale version of either page does more harm than not having it.
5. **Contact form recipient** — `CONTACT_RECIPIENT` in `config.php` currently points at `info@dynabyte.co.bw`; confirm that's the right inbox before launch, and test a real submission end-to-end on the production host.

## Deployment

Any PHP 8-capable host works (shared hosting/cPanel, a VPS, etc.) — upload the
whole folder as-is. No database, no build step. `.htaccess` (Apache) blocks
direct access to `config.php`, `enquiries.log`, and the Docker files below;
if the host runs Nginx instead, add equivalent `location` blocks denying
those files.

### Render

Render has no native PHP runtime, so `Dockerfile` + `docker-entrypoint.sh`
run the site as Apache + PHP in a container:

- `Dockerfile` — `php:8.2-apache`, with `.htaccess` overrides enabled
  (`AllowOverride All`, off by default in that image).
- `docker-entrypoint.sh` — retargets Apache from port 80 to whatever port
  Render assigns at runtime via `$PORT`.

In the Render dashboard: **New → Web Service**, connect this repo, leave the
build/start command fields blank (Render builds the `Dockerfile` directly),
and deploy. No environment variables are required for the site to run.

**Two things Render's free/starter web services don't give you, that this
site's contact form assumes:**

1. **A mail transport.** `mail()` in `contact-handler.php` has nothing to
   send through on Render — there's no local sendmail/postfix. Every
   enquiry still lands in `enquiries.log` (see below), so nothing is lost,
   but no email will actually arrive until this is wired to real SMTP (see
   the Contact form section above).
2. **A persistent disk.** Render's default web service filesystem is
   ephemeral — it resets on every deploy and on restarts. `enquiries.log`
   will not survive either. Either add a Render persistent disk (paid) and
   point the log path at it, or treat SMTP as the real fix rather than the
   log as a durable record.
