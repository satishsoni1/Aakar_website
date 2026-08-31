# Aakar Architects & Consultants — website

Laravel **10** application (runs on **PHP 8.1**+). Converted from the original
static HTML pages, with an enlarged type scale for readability, a responsive
layout + mobile nav, a rolling client-logo bar, and the shared architectural
renders wired in.

## Requirements

- PHP >= 8.1
- Composer

## Run locally

```bash
composer install
cp .env.example .env        # already present after create-project
php artisan key:generate    # only if APP_KEY is empty
php artisan serve
```

Visit http://127.0.0.1:8000.

There is **no database** and **no build step** — CSS/JS are plain files in
`public/`. Blade views are server-rendered.

## Structure

| Path | Purpose |
|------|---------|
| `routes/web.php` | one route per page + `POST /contact` |
| `app/Http/Controllers/PageController.php` | renders the home page |
| `config/clients.php` | ordered list of client logos (file + name) — used by the rolling bar and the Clients page grid |
| `app/Http/Controllers/ContactController.php` | contact form: validates, saves to `contact_enquiries`, emails the team, redirects back with a flash message |
| `app/Models/ContactEnquiry.php`, `app/Mail/ContactEnquiryMail.php` | enquiry model + mailable (`resources/views/emails/contact-enquiry.blade.php`) |
| `resources/views/layouts/app.blade.php` | master layout (head, fonts, CSS/JS) |
| `resources/views/partials/` | `nav`, `footer`, `client-bar` |
| `resources/views/pages/` | the 7 pages |
| `public/css/site.css` | the whole stylesheet (versioned via `?v=` in the layout) |
| `public/js/site.js` | custom cursor, scroll-reveal, mobile nav, accordion, project tabs |

## Swapping in real assets

All images live in `public/images/`.

| File | Used for | Notes |
|------|----------|-------|
| `logo.png` | nav + footer + favicon | The real Aakar logo. It is rendered **white** on the dark header via a CSS filter (`.nav-logo-mark`). To show it in brand colour instead, drop a white/transparent PNG here and remove the `filter:` line in `site.css`. |
| `hero.jpg` | home hero background | Shown very subtly (opacity ~0.16). Landscape image works best. Home hero auto-hides it if the file is missing. |
| `hero-glass.jpg` | inner-page hero accent (Who We Are) | |
| `projects/p1.jpg … p6.jpg` | "Selected Work" gallery on Clients & Projects, and inner-page hero accents | Portrait 3:4 crops look best in the gallery. |
| `clients/*.png` | the 45 client logos (from aakararchitect.org/our-clients) | Shown on light chips so the mostly-dark wordmarks stay legible on the dark theme. |

### Client logos

The rolling bar (`resources/views/partials/client-bar.blade.php`) and the grid on
the Clients & Projects page both read **`config/clients.php`** — an ordered list
of `['file' => '…​.png', 'name' => '…']`. To add / reorder / rename, edit that
file and drop the PNG in `public/images/clients/`.

## Contact form

`POST /contact` validates the input, **stores it in the `contact_enquiries`
table**, then **emails it** to `config('mail.contact_to')` (env `CONTACT_TO`,
default `admin@aakararchitect.org`) using `App\Mail\ContactEnquiryMail`. A mail
failure is caught and logged — the DB row is still saved and the visitor still
sees the thank-you. A hidden honeypot field (`website`) rejects bot spam.

Setup: run `php artisan migrate`, and configure `MAIL_*` + `CONTACT_TO` in
`.env` (see `DEPLOY.md` §3b).
