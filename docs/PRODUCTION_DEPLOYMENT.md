# Production Deployment

This document explains how to configure the Laravel app safely on a live server without committing secrets into Git.

## Important Rule

Do not commit your real `.env` file.

- `.env` is gitignored by design.
- It may contain database passwords, API tokens, and other secrets.
- Keep server credentials only on the server or in your hosting control panel.

## Required Environment Fixes

For production, make sure these values are correct:

```env
APP_NAME="WhatsApp Order Management Tool"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
APP_TIMEZONE=Asia/Karachi
```

If your hosting setup points the domain directly to Laravel's `public` folder, use:

```env
APP_URL=https://your-domain.com
```

If your hosting setup serves the app from `/public`, use:

```env
APP_URL=https://your-domain.com/public
```

Do not use an invalid value like:

```env
APP_URL=http:https://your-domain.com/public/
```

## Application Key

Laravel requires a valid `APP_KEY`. If it is empty, generate it on the server:

```bash
php artisan key:generate --force
```

## Database Configuration

Example MySQL setup:

```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Do not leave `DB_USERNAME` and `DB_PASSWORD` commented out on a real server unless your database truly does not require them.

## Recommended Production Settings

These settings work with the current project structure:

```env
SESSION_DRIVER=database
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
CACHE_STORE=database
```

## Why `APP_URL` Matters

Uploaded files such as:

- business logos
- category images
- product images
- payment proofs

use Laravel's filesystem URL generation. If `APP_URL` is wrong, public file URLs may break.

## Post-Deployment Commands

After updating `.env`, run:

```bash
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
```

If you plan to use queued WhatsApp Cloud API jobs later, also run:

```bash
php artisan queue:work
```

## Quick Production Checklist

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` is valid
- `APP_KEY` exists
- database credentials are correct
- `php artisan migrate --force` has been run
- `php artisan storage:link` has been run
- cached config has been rebuilt

## Notes for This Project

- The current app supports MySQL and MariaDB.
- The MVP uses `wa.me` click-to-send only.
- The advanced WhatsApp Cloud API layer still requires real Meta credentials before live sending can work.
