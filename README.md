# Customer Loyalty Rewards App

## What the app does
A full-stack **Laravel 12** web application that lets customers:
* **Earn points** by entering a unique 10-character secret code (`XXXXX-XXXXX`) hidden inside each product box.
* **Redeem points** for predefined rewards with live stock tracking and progress indicators.
* View their **point balance** and immutable **ledger history**.
* Administrators can manage **batches**, **rewards**, and **redemptions**, and view an **admin dashboard** with real-time metrics.

## Tech stack & Requirements
- **Framework**: Laravel 12 (`laravel/framework: ^12.0`)
- **Language**: PHP 8.2+ (verified on PHP 8.5)
- **Database**: SQLite (file-based, zero external server required)
- **Frontend**: Blade templates with **Tailwind CSS v4** & **Vite 7** (`@tailwindcss/vite`)
- **Testing**: PHPUnit 11 (`php artisan test`)

## Setup steps
1. **Install PHP dependencies**
   ```bash
   composer install
   ```
2. **Install Node dependencies & build frontend assets**
   ```bash
   npm install
   npm run build
   ```
3. **Copy the environment file**
   ```bash
   cp .env.example .env
   ```
   Ensure `CODE_HMAC_SECRET` is set in `.env` (a default is provided in `.env.example`).
4. **Generate the application key**
   ```bash
   php artisan key:generate
   ```
5. **Create the SQLite database file**
   ```bash
   touch database/database.sqlite
   ```
6. **Run migrations and seed data** (creates admin & customer accounts, sample rewards, and a demo batch with 5 codes)
   ```bash
   php artisan migrate --seed
   ```
   The seeder prints the plaintext demo codes to the console – copy them for testing the claim flow.
7. **Run the test suite**
   ```bash
   php artisan test
   ```
8. **Start the development server**
   ```bash
   php artisan serve
   ```
   Or run the combined dev server + Vite watcher:
   ```bash
   composer run dev
   ```

## Demo login credentials
- **Admin**: `admin@example.com` / `password`
- **Customer**: `customer@example.com` / `password`

## Feature list
- **Code claim** with auto-formatting (`XXXXX-XXXXX`, hyphen-optional), rate-limiting (5 failed attempts → 10 min lockout), and atomic DB update.
- **Points ledger** – immutable append-only record; balance computed from `SUM(delta)`.
- **Rewards catalog** – search & filter, progress bars toward goals, stock management, and admin CRUD with descriptions.
- **Redemption workflow** – `pending` → `fulfilled` (admin action) with confirmation modals.
- **Admin dashboard** – claim rate progress, totals, top 5 customers, pending redemptions queue.
- **Batch management** – generate batches, download plaintext codes as CSV once, void batches.
- **My Points & My Redemptions** – current balance, summary totals, ledger history, and fulfillment status.
- **Authentication** – register/login/logout with password visibility toggle using Laravel's built-in auth.
