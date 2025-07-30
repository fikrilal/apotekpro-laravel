# Quick Reference Guide

Essential commands and information for ApotekPro development.

## Quick Start (TL;DR)

```bash
git clone https://github.com/fikrilal/apotekpro-laravel.git
cd apotekpro-laravel
composer install && npm install
cp .env.example .env
php artisan key:generate
# Configure database in .env
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

**Default Login**: `admin@apotekpro.com` / `password123`

## Database Quick Setup

```sql
CREATE DATABASE apotekpro_pharmacy;
```

```env
DB_DATABASE=apotekpro_pharmacy
DB_USERNAME=root
DB_PASSWORD=
```

## User Roles & Access

| Role           | Email                      | Password      | Access               |
| -------------- | -------------------------- | ------------- | -------------------- |
| **Admin**      | `admin@apotekpro.com`      | `password123` | Full system access   |
| **Pharmacist** | `pharmacist@apotekpro.com` | `password123` | Limited admin access |
| **Customer**   | `customer@apotekpro.com`   | `password123` | Customer portal      |

## Key URLs

-   **Admin**: `/admin/dashboard`
-   **Pharmacist**: `/dashboard`
-   **Customer**: `/customer/dashboard`
-   **Login**: `/login`
-   **Register**: `/register`

## Essential Commands

```bash
# Development
php artisan serve              # Start server
npm run dev                   # Build assets
php artisan migrate:fresh --seed  # Reset database

# Clear caches
php artisan optimize:clear    # Clear all caches
php artisan config:clear      # Clear config cache
php artisan route:clear       # Clear route cache

# Database
php artisan migrate           # Run migrations
php artisan db:seed          # Run seeders
php artisan tinker           # Database REPL

# Generate
php artisan make:controller Name
php artisan make:model Name -m
php artisan make:migration name
```

## Project Structure

```
├── app/Http/Controllers/
│   ├── Admin/               # Admin controllers
│   ├── Customer/            # Customer controllers
│   └── Auth/               # Authentication
├── resources/views/
│   ├── admin/              # Admin views
│   ├── customer/           # Customer views
│   ├── layouts/            # Layout templates
│   └── components/         # Reusable components
├── database/
│   ├── migrations/         # Database schema
│   └── seeders/           # Sample data
└── routes/web.php         # Application routes
```

## Common Issues & Fixes

| Issue              | Solution                                  |
| ------------------ | ----------------------------------------- |
| 500 Error          | `php artisan optimize:clear`              |
| Assets not loading | `npm run dev && php artisan storage:link` |
| Database error     | Check `.env` database config              |
| Permission error   | `chmod -R 775 storage bootstrap/cache`    |
| Migration fails    | `php artisan migrate:fresh`               |

## Development Workflow

1. **Make changes** to code
2. **Clear cache** if needed: `php artisan optimize:clear`
3. **Build assets**: `npm run dev`
4. **Test** functionality
5. **Commit** changes

## Database Schema Overview

| Table             | Purpose               |
| ----------------- | --------------------- |
| `users`           | User authentication   |
| `tabel_obat`      | Drug inventory        |
| `tabel_supplier`  | Supplier information  |
| `tabel_pelanggan` | Customer data         |
| `pembelian`       | Purchase transactions |
| `penjualan`       | Sales transactions    |
| `keranjang`       | Shopping cart         |

## Environment Variables

```env
APP_NAME="ApotekPro Pharmacy"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apotekpro_pharmacy
DB_USERNAME=root
DB_PASSWORD=
```
