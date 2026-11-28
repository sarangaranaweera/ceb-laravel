# CEB Contractor Billing (Laravel)

Laravel port of the legacy CEB contractor billing application.

## Requirements

- PHP 8.2+
- MySQL (XAMPP)
- Composer, Node.js

## Setup

```bash
cd ceb-laravel
composer install
cp .env.example .env   # if needed; configure DB
php artisan key:generate
npm install && npm run build
php artisan migrate --seed
php artisan ceb:import-legacy --skip-bills
```

To import historical bills and line items from the legacy `cebnew` database (optional, can be large):

```bash
php artisan ceb:import-legacy
```

## Administrator account (seeder)

Set credentials only in `.env` (never on the login page or in committed code), then run `php artisan db:seed`:

```env
ADMIN_USERNAME=admin
ADMIN_EMAIL=admin@ceb.local
ADMIN_PASSWORD=your-secure-password
```

Optional demo contractor for local development only:

```env
SEED_DEMO_CONTRACTOR=true
DEMO_CONTRACTOR_PASSWORD=your-demo-password
```

## Local URL (XAMPP)

http://localhost:8080/ceb-laravel/public

Legacy data is read from MySQL database `cebnew` (`LEGACY_DB_DATABASE` in `.env`).