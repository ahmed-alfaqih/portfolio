# Installation Guide - Enterprise Laravel Portfolio

This document provides step-by-step instructions to set up **Ahmed Mahmoud Ali Al-Faqih's** enterprise portfolio on your local development environment or server.

## System Requirements

- **PHP**: 8.2 or 8.3 (with `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `gd` extensions enabled)
- **Composer**: 2.6+
- **Database**: MySQL 8.0+ / MariaDB 10.5+ (or SQLite for local testing)
- **Node.js**: 18.0+ & npm 9.0+

---

## Step 1: Clone Repository & Install Dependencies

```bash
git clone https://github.com/ahmed-alfaqih/enterprise-portfolio.git
cd enterprise-portfolio

# Install PHP dependencies
composer install --optimize-autoloader

# Install Node.js assets
npm install
```

---

## Step 2: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update your `.env` file with your MySQL database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ahmed_portfolio_db
DB_USERNAME=root
DB_PASSWORD=secret
```

---

## Step 3: Run Database Migrations & Seeders

```bash
# Execute schema migrations and populate initial portfolio data
php artisan migrate --seed
```

This creates the default administrator user:
- **Email**: `ahmed.alfaqih.dev@gmail.com`
- **Username**: `admin`
- **Password**: `password123`

---

## Step 4: Symlink Storage & Start Local Server

```bash
# Create storage link for uploaded images
php artisan storage:link

# Start Laravel development server
php artisan serve
```

Access the application in your browser at `http://127.0.0.1:8000`.
