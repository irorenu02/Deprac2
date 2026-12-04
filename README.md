# Pickleball Inventory

A Laravel 12 + Breeze inventory app for tracking pickleball equipment, with user accounts, equipment CRUD, search/filters, and PDF/Excel reports.

## Features

- Registration, login (email or username), email verification, and password reset
- Per-user equipment inventory — users only see and manage their own items
- Create, view, edit, delete, search, and filter equipment by category and availability
- Dashboard and report summaries (item counts, availability, total inventory value, category breakdown)
- Download reports as PDF (DomPDF) or Excel (Maatwebsite Excel)
- Database seeder with sample pickleball gear

## Setup

```bash
composer install
npm install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Configure `DB_*` values in `.env`, then:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

If you already have the database migrated, run `php artisan db:seed` to add the demo data without touching existing tables.

### Demo account

| Email | Password |
| --- | --- |
| `test@example.com` | `password` |

You can also register a new account. A username is optional; one is generated from your email if omitted.

## Useful commands

```bash
php artisan test        # run the test suite
vendor\bin\pint         # format PHP code
npm run dev             # Vite dev server
```

## Main routes

| Route | Description |
| --- | --- |
| `/dashboard` | Overview and quick links |
| `/equipment` | Inventory list with search/filters |
| `/equipment/create` | Add an item |
| `/equipment/{equipment}` | Item details |
| `/equipment/{equipment}/edit` | Edit an item |
| `/reports` | Inventory summary |
| `/reports/pdf` | Download PDF report |
| `/reports/excel` | Download Excel report |
