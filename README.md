# Bunyan Accounting — بنيان للحسابات

A bilingual (Arabic/English) accounting and finance system for small and mid-size companies, built with Laravel 12 + Livewire 3.

## What it does

- Sales and purchase invoices with lines, discounts, 14% VAT and statuses (draft, sent, partially paid, paid, overdue)
- Automatic double-entry posting: every invoice, receipt and payment voucher creates a balanced journal entry
- Chart of accounts ready for the Egyptian chart of accounts, with cash and bank sub-accounts
- Customers and suppliers with statements and balances
- Items and simple inventory with stock valuation and reorder alerts
- Cash boxes and bank accounts with receipt and payment vouchers
- Manual journal entries with a live balance check
- Reports: trial balance, profit and loss, balance sheet, VAT report, customer statement
- Roles (admin, accountant, viewer) enforced server-side, plus multiple branches
- Arabic-first UI with an English switch, dark and light themes

## Demo

- Landing page: the site root
- Live demo: `/demo/admin` (one click, no signup) or `/login`
- Accounts: `admin@bunyan.demo`, `accountant@bunyan.demo`, `viewer@bunyan.demo` — password `Demo@2026`
- The demo ships with a seeded contracting and trading company (Al-Ahram Contracting & Supplies) covering five months of invoices, purchases, payroll and expenses.

## Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Deploy

The included `Dockerfile` builds the app on PHP 8.4, migrates and seeds SQLite on boot, and serves it on `$PORT`.
