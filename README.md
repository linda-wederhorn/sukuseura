# Sukuseura

A website for a small family association: public pages, a members-only area and a simple admin.

**Status:** stage 2: public pages and the admin. The members area comes next.

## Stack

Laravel 13 on PHP 8.4 and PostgreSQL, React with Inertia for the public pages, Filament for the admin.
Deployed from GitHub Actions over FTPS to shared hosting with no SSH and no Node.

## Local development

    composer install && npm install
    cp .env.example .env && php artisan key:generate
    php artisan migrate --seed
    npm run build && php artisan serve

Set `ADMIN_EMAIL` in `.env`, run `php artisan app:deploy`, then use "forgot password" at `/admin`
(with `MAIL_MAILER=log` the link is in `storage/logs`).

## Deployment

The `Deploy test` workflow is run by hand from `main`. Server details live in repository secrets
(`FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, `APP_DIR`, `WEB_DIR`, `APP_PATH`) and in a `.env` file created
on the server from `env.test.example`. The app is uploaded as one archive, because thousands of small files over FTPS
are far too slow on this host. `cron.php` unpacks it and runs `app:deploy` (migrations, assets, first admin, demo content).

All names and content in this repository are made up.
