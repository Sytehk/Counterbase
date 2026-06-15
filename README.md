<p align="center"><img src="public/brand/logo.png" alt="Counterbase" width="360"></p>

# Counterbase

Counterbase is a self-hosted point of sale and inventory system for retail stores. It runs the counter, the stock room and the back office from one web app, with no monthly fees.

## Features

- **Selling:** a fast POS screen with discounts, split and QR payments, weighed items, returns and refunds, a customer display, a self-ordering kiosk, digital receipts and offline selling.
- **Customers:** sales history, quotations, customer accounts, loyalty points, store credit and customer payments.
- **Shifts and cash:** opening and closing shifts, cash drawer counts and pay-outs.
- **Products and inventory:** products, kits, categories, brands, units, barcode labels, shelf locations, batches with expiry dates, stock adjustments, stock takes and transfers between stores.
- **Purchasing:** suppliers, purchases, receiving, purchase returns, supplier payments and expenses.
- **Online sales:** two-way sync with Shopify and WooCommerce stores, including channel orders.
- **Accounting and reports:** automatic bookkeeping, sales and stock reports, scheduled reports and multi-component taxes.
- **Administration:** multiple stores and terminals, users and roles, languages, backups, hardware setup and WhatsApp document sharing.

## Tech stack

- PHP 8.3 and Laravel
- Blade, Alpine.js and Tailwind CSS, built with Vite
- MySQL

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Fill in the database settings and `ADMIN_NAME`, `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`. Set the company name, country, currency and timezone at the top of `database/seeders/CompanySeeder.php`. Then:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

This creates the tables, the company with its first store, and the first admin account. Sign in with the admin email and password from `.env`.

To try the app with sample data, run `php artisan db:seed --class=DemoDataSeeder`. Remove it again with `php artisan pos:clear-sample-data`.

## Author

Built by [AceNetics](https://acenetics.dev).
