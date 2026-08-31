# Deploying to shared hosting (cPanel / PHP 8.1)

This project is **Laravel 10**, locked to install on **PHP 8.1**
(`composer.json` has `config.platform.php = 8.1.34`).

> The earlier "your lock file does not contain a compatible set of packages …
> requires php ^8.3 … laravel/framework v13" error came from a **different**
> folder (a fresh Laravel 13 install). Deploy *this* `aakar-laravel` folder
> and that error goes away.

---

## 1. Upload

Upload the **whole `aakar-laravel` folder** (everything: `app/`, `bootstrap/`,
`config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`,
`artisan`, `composer.json`, `composer.lock`).

You do **not** need `node`/`npm` — there is no front-end build.

## 2. Install PHP dependencies

If `composer` is available over SSH (it is on your box):

```bash
cd ~/aakar-laravel        # wherever you put it
composer install --no-dev --optimize-autoloader
```

If you cannot run composer on the server, run the command above **locally**
first and upload the resulting `vendor/` folder along with everything else.

## 3. Environment file

```bash
cp .env.production.example .env
php artisan key:generate      # skip if you keep the key already in the file
php artisan config:clear
```

Edit `.env`: set `APP_URL` to your real domain.

## 3b. Database + mail (for the contact form)

The contact form **saves every enquiry to a `contact_enquiries` table** and also
**emails it** to `CONTACT_TO` (default `admin@aakararchitect.org`).

1. cPanel → **MySQL Databases**: create a database and a user, add the user to
   the database with **All Privileges**.
2. Put those credentials in `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
3. Create the table:

   ```bash
   php artisan migrate --force
   ```

4. cPanel → **Email Accounts**: create e.g. `website@your-domain.com`, then set
   `MAIL_USERNAME` / `MAIL_PASSWORD` / `MAIL_HOST` / `MAIL_PORT` in `.env`
   (cPanel shows the exact SMTP settings under *Connect Devices*). Set
   `CONTACT_TO` to where enquiries should land.
5. Test:

   ```bash
   php artisan tinker --execute="Mail::raw('test', fn(\$m)=>\$m->to(config('mail.contact_to'))->subject('test'));"
   ```

If mail can't be configured yet, the site still works — enquiries are stored in
the database (and a failure is written to `storage/logs/laravel.log`). View them
with phpMyAdmin, or ask me to add a small protected admin page.

## 4. Point the web server at `public/`

**Preferred:** in cPanel → *Domains* (or *Addon/Subdomains*), set the
**Document Root** to `.../aakar-laravel/public`.

**If you can't change the Document Root** and everything must live inside
`public_html/`:

1. Put all the project files directly in `public_html/`.
2. Rename `public_html-root.htaccess` (included) to `.htaccess` in
   `public_html/`. It forwards requests into `public/` and blocks direct
   access to `.env`, `vendor/`, etc.

## 5. Permissions

```bash
chmod -R 775 storage bootstrap/cache
```

(On cPanel `755` is usually enough; the web user owns the files.)

> **Do NOT run `php artisan storage:link`.** This site serves every image from
> `public/images/` directly and never uses the public storage disk, so the
> symlink isn't needed. Many shared hosts also disable PHP's `symlink()`
> function, which makes that command fail with
> `Call to undefined function ... symlink()` — that error is safe to ignore.

## 6. Production caches (optional but recommended)

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Re-run these after any change. `php artisan optimize:clear` undoes them.

## 7. Check

Visit the domain. All seven pages should load; the contact form should show a
"thank you" message after submitting. Enquiries are written to
`storage/logs/laravel.log` until SMTP is configured in `ContactController`.

---

## Security note (important)

Laravel 10 is past its official support window. `composer audit` currently
reports advisories for `laravel/framework` (CRLF injection in the `email`
validation rule; signed-URL path confusion) that **will not be patched in the
10.x line**.

The clean fix is to ask your host to enable **PHP 8.2 or 8.3** for this domain
(cPanel → *MultiPHP Manager*). Then this project can be moved to the current
Laravel 12 release, which is fully supported. Let me know if you want that
version prepared.
