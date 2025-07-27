# 🚀 Project Setup - ApotekPro

## 📋 Overview

This document covers the initial project setup for ApotekPro, including environment preparation, directory structure creation, and initial configuration.

## 🎯 Prerequisites

-   Windows 10/11
-   XAMPP with PHP 8.1+ and MariaDB/MySQL
-   Composer (PHP dependency manager)
-   Node.js and npm
-   Git
-   VS Code or preferred IDE

## 📁 Project Structure Creation

### 1. Create Project Directory

```powershell
# Navigate to development folder
cd C:\Development\_SIDE

# Create project directory
mkdir apotekpro-laravel
cd apotekpro-laravel
```

### 2. Initialize Git Repository

```powershell
# Initialize git repository
git init

# Create .gitignore file
# (This will be created by Laravel later)
```

## 📝 Product Name Evolution

### Original Concept

-   **Initial Name**: Dr. CRUD
-   **Reason for Change**: Better branding and market positioning

### Final Product Name

-   **New Name**: ApotekPro
-   **Meaning**: Professional Pharmacy Management System
-   **Brand Identity**: Modern, professional, Indonesian market-focused

### Documentation Updates Required

The following documentation files were updated to reflect the new product name:

-   `docs/product/APOTEKPRO_PRD.md`
-   `docs/product/SETUP_GUIDE.md`
-   `docs/product/MVP_ARCHITECTURE.md`
-   `docs/product/PROJECT_ROADMAP.md`

## 🏗️ Initial Directory Structure

```
apotekpro-laravel/
├── docs/
│   ├── product/
│   │   ├── APOTEKPRO_PRD.md
│   │   ├── DATABASE_SCHEMA.md
│   │   ├── MVP_ARCHITECTURE.md
│   │   ├── MVP_FEATURES.md
│   │   ├── PROJECT_ROADMAP.md
│   │   └── SETUP_GUIDE.md
│   └── technical/
│       └── README.md (this documentation)
└── [Laravel files will be created in next step]
```

## 🎯 Project Goals

### Primary Objectives

1. **Pharmacy Management**: Complete POS and inventory system
2. **Learning Resource**: Comprehensive documentation for educational purposes
3. **Modern Stack**: Laravel 10 with contemporary tools and practices
4. **Scalability**: Architecture ready for future enhancements

### Key Features to Implement

-   Supplier management
-   Customer database
-   Drug/medicine inventory
-   Sales transactions
-   Purchase management
-   Stock tracking
-   User authentication
-   Admin dashboard

## 🔧 Environment Verification

### PHP Version Check

```powershell
php --version
# Expected: PHP 8.1.25 or higher
```

### Composer Verification

```powershell
composer --version
# Expected: Composer version 2.x
```

### Node.js and npm Check

```powershell
node --version
npm --version
# Expected: Node.js 16+ and npm 8+
```

### Database Service

-   XAMPP Control Panel → Start Apache and MySQL
-   Verify MariaDB/MySQL is running on port 3306

## 📊 Project Planning

### Development Phases

1. **Phase 1**: Project setup and Laravel installation
2. **Phase 2**: Frontend template integration
3. **Phase 3**: Database design and implementation
4. **Phase 4**: Model and relationship creation
5. **Phase 5**: Controller and view development
6. **Phase 6**: Authentication and authorization
7. **Phase 7**: Testing and quality assurance
8. **Phase 8**: Deployment preparation

### Technology Decisions

-   **Framework**: Laravel 10.3.3 (latest stable)
-   **PHP Version**: 8.1.25 (XAMPP default)
-   **Database**: MariaDB (XAMPP default)
-   **Frontend**: Bootstrap 5 + AdminLTE 3
-   **Build Tool**: Vite (Laravel default)
-   **Authentication**: Laravel Breeze

## ✅ Completion Checklist

-   [x] Project directory created
-   [x] Product name finalized (ApotekPro)
-   [x] Documentation structure planned
-   [x] Environment prerequisites verified
-   [x] Technology stack decided
-   [x] Project goals defined
-   [x] Development phases outlined

## 🔗 Next Steps

After completing this setup:

1. Proceed to [Laravel Installation](./02-LARAVEL-INSTALLATION.md)
2. Configure environment variables
3. Set up database connection
4. Install frontend dependencies

## 📚 References

-   [Laravel Documentation](https://laravel.com/docs)
-   [Composer Documentation](https://getcomposer.org/doc/)
-   [XAMPP Documentation](https://www.apachefriends.org/index.html)

---

**Created**: July 27, 2025  
**Status**: ✅ Complete  
**Next**: [Laravel Installation](./02-LARAVEL-INSTALLATION.md)
