# 🏗️ Laravel Installation - ApotekPro

## 📋 Overview

This document covers the Laravel framework installation, initial configuration, and project structure setup for ApotekPro.

## 🎯 Prerequisites

-   Completed [Project Setup](./01-PROJECT-SETUP.md)
-   PHP 8.1+ installed and verified
-   Composer installed globally
-   XAMPP running with MySQL/MariaDB

## 🚀 Laravel Installation Process

### 1. Install Laravel Framework

```powershell
# Navigate to project directory
cd C:\Development\_SIDE\apotekpro-laravel

# Install Laravel using Composer
composer create-project laravel/laravel . "10.*"
```

**Command Explanation**:

-   `create-project`: Creates a new project from a package
-   `laravel/laravel`: The Laravel framework package
-   `.`: Install in current directory
-   `"10.*"`: Specify Laravel version 10.x (latest stable)

**Expected Output**:

```
Creating a "laravel/laravel" project at "./."
Installing laravel/laravel (v10.3.3)
  - Installing laravel/laravel (v10.3.3): Extracting archive
Created project in C:\Development\_SIDE\apotekpro-laravel
> @php -r "file_exists('.env') || copy('.env.example', '.env');"
> @php artisan key:generate --ansi
```

### 2. Verify Laravel Installation

```powershell
# Check Laravel version
php artisan --version
# Expected: Laravel Framework 10.3.3

# List available Artisan commands
php artisan list
```

### 3. Initial Laravel Project Structure

After installation, the project structure will be:

```
apotekpro-laravel/
├── app/                    # Application core files
│   ├── Console/           # Artisan commands
│   ├── Exceptions/        # Exception handling
│   ├── Http/             # Controllers, middleware, requests
│   ├── Models/           # Eloquent models
│   └── Providers/        # Service providers
├── bootstrap/             # Framework bootstrap files
├── config/               # Configuration files
├── database/             # Migrations, seeders, factories
│   ├── factories/        # Model factories
│   ├── migrations/       # Database migrations
│   └── seeders/          # Database seeders
├── docs/                 # Project documentation
├── public/               # Web-accessible files
├── resources/            # Views, assets, lang files
│   ├── css/             # CSS files
│   ├── js/              # JavaScript files
│   └── views/           # Blade templates
├── routes/               # Route definitions
├── storage/              # Logs, cache, uploads
├── tests/                # Test files
├── vendor/               # Composer dependencies
├── .env                  # Environment variables
├── artisan               # Artisan CLI tool
├── composer.json         # PHP dependencies
├── package.json          # Node.js dependencies
└── vite.config.js        # Vite build configuration
```

## ⚙️ Environment Configuration

### 1. Database Configuration

Edit `.env` file for database connection:

```env
# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apotekpro_pharmacy
DB_USERNAME=root
DB_PASSWORD=
```

**Why these settings?**:

-   `DB_CONNECTION=mysql`: Use MySQL driver (compatible with MariaDB)
-   `DB_HOST=127.0.0.1`: Local XAMPP database
-   `DB_PORT=3306`: Default MySQL port
-   `DB_DATABASE=apotekpro_pharmacy`: Our custom database name
-   `DB_USERNAME=root`: XAMPP default user
-   `DB_PASSWORD=`: Empty for local XAMPP

### 2. Application Configuration

```env
# Application Configuration
APP_NAME=ApotekPro
APP_ENV=local
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
APP_DEBUG=true
APP_URL=http://localhost:8001
```

**Key Changes**:

-   `APP_NAME=ApotekPro`: Our application name
-   `APP_URL=http://localhost:8001`: Custom port to avoid conflicts

### 3. Session Configuration

```env
# Session Configuration
SESSION_DRIVER=database
SESSION_LIFETIME=120
```

**Why database sessions?**:

-   Better for multi-user applications
-   Persistent across server restarts
-   Easier to manage user sessions

## 🗄️ Database Setup

### 1. Create Database

```sql
-- Connect to MySQL via phpMyAdmin or command line
CREATE DATABASE apotekpro_pharmacy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Test Database Connection

```powershell
# Test database connection
php artisan migrate:status
```

If successful, you'll see migration status table.

## 🔧 Laravel Configuration

### 1. Generate Application Key

```powershell
# Generate unique application key (already done during installation)
php artisan key:generate
```

### 2. Configure Session Table

```powershell
# Create sessions table migration
php artisan session:table

# Run the migration
php artisan migrate
```

**Expected Output**:

```
Migration table created successfully.
Migrating: 2025_07_27_145457_create_sessions_table
Migrated:  2025_07_27_145457_create_sessions_table (45.67ms)
```

### 3. Clear Configuration Cache

```powershell
# Clear configuration cache
php artisan config:clear

# Cache configuration for better performance
php artisan config:cache
```

## 🌐 Development Server

### 1. Start Laravel Development Server

```powershell
# Start server on custom port
php artisan serve --port=8001
```

**Why port 8001?**:

-   Port 8000 might be used by other projects
-   Port 8001 ensures no conflicts
-   Matches our APP_URL configuration

### 2. Verify Installation

Open browser and navigate to: `http://localhost:8001`

You should see the Laravel welcome page with:

-   Laravel version information
-   Links to documentation
-   Environment information

## 🔍 Installation Verification

### 1. Check Artisan Commands

```powershell
# List all available commands
php artisan list

# Check specific command help
php artisan help migrate
```

### 2. Check Dependencies

```powershell
# View installed packages
composer show

# Check for updates
composer outdated
```

### 3. Verify File Permissions

Ensure these directories are writable:

-   `storage/`
-   `bootstrap/cache/`

## ❌ Common Issues & Solutions

### Issue 1: Composer Not Found

**Error**: `'composer' is not recognized as an internal or external command`

**Solution**:

```powershell
# Install Composer globally
# Download from: https://getcomposer.org/download/
# Run the installer and restart terminal
```

### Issue 2: PHP Extensions Missing

**Error**: `ext-xyz is missing from your system`

**Solution**:
Enable required extensions in `php.ini`:

```ini
extension=fileinfo
extension=openssl
extension=pdo_mysql
extension=mbstring
extension=tokenizer
extension=xml
extension=ctype
extension=json
```

### Issue 3: Database Connection Failed

**Error**: `SQLSTATE[HY000] [2002] No connection could be made`

**Solution**:

1. Start XAMPP MySQL service
2. Verify database exists
3. Check `.env` database credentials

### Issue 4: Permission Denied

**Error**: `Permission denied` on storage directories

**Solution**:

```powershell
# On Windows, ensure full control permissions for:
# - storage/ folder
# - bootstrap/cache/ folder
```

## 📊 Installation Summary

| Component          | Version   | Status        |
| ------------------ | --------- | ------------- |
| Laravel Framework  | 10.3.3    | ✅ Installed  |
| PHP                | 8.1.25    | ✅ Compatible |
| Composer           | 2.x       | ✅ Working    |
| Database           | MariaDB   | ✅ Connected  |
| Development Server | Port 8001 | ✅ Running    |

## ✅ Completion Checklist

-   [x] Laravel framework installed
-   [x] Environment variables configured
-   [x] Database connection established
-   [x] Session table created
-   [x] Development server running
-   [x] Installation verified
-   [x] Basic configuration completed

## 🔗 Next Steps

After completing Laravel installation:

1. Proceed to [Environment Configuration](./03-ENVIRONMENT-CONFIG.md)
2. Set up [Frontend Dependencies](./04-FRONTEND-SETUP.md)
3. Design database schema
4. Create migrations and models

## 📚 Key Artisan Commands Reference

```powershell
# Project management
php artisan serve --port=8001          # Start development server
php artisan key:generate               # Generate application key
php artisan config:clear               # Clear configuration cache

# Database operations
php artisan migrate                    # Run migrations
php artisan migrate:status             # Check migration status
php artisan db:seed                    # Run database seeders

# Development helpers
php artisan list                       # List all commands
php artisan tinker                     # Interactive shell
php artisan --version                  # Check Laravel version
```

---

**Created**: July 27, 2025  
**Status**: ✅ Complete  
**Previous**: [Project Setup](./01-PROJECT-SETUP.md)  
**Next**: [Environment Configuration](./03-ENVIRONMENT-CONFIG.md)
