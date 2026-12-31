# Sukuseura

A website for a small family association: public pages, a members-only area and a simple admin.

**Status:** stage 0, a feasibility probe that checks the hosting supports the planned stack.

## Stack

Laravel 13 on PHP 8.4 and PostgreSQL, deployed from GitHub Actions over FTPS to shared hosting
with no SSH and no Node. React (Inertia) and Filament come in the next stages.

## Deployment

The `Deploy test` workflow is run by hand from `main`. Server details live in repository secrets
(`FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, `APP_DIR`, `WEB_DIR`, `APP_PATH`) and in a `.env` file created
on the server from `env.test.example`. The app is uploaded as one archive, because thousands of small files over FTPS
are far too slow on this host. `cron.php` unpacks it and runs the migrations.

All names and content in this repository are made up.
