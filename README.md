# Enterprise Personal Portfolio - Ahmed Mahmoud Ali Al-Faqih

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-ff2d20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777bb4?style=for-the-badge&logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479a1?style=for-the-badge&logo=mysql)](https://mysql.com)
[![Cybersecurity](https://img.shields.io/badge/Cybersecurity-Specialization-06b6d4?style=for-the-badge)](https://ahmedalfaqih.dev)

A world-class, enterprise-grade personal portfolio and content management system for **Ahmed Mahmoud Ali Al-Faqih**, Software Developer specializing in Laravel, Python, C++, MySQL, and Cybersecurity.

---

## 🌟 Key Highlights

- **Aesthetics**: Modern minimalist Glassmorphism UI with Dark Mode by default, HSL blue and white palette, and smooth micro-animations.
- **Backend Core**: Laravel 12 with PHP 8.3, Eloquent ORM, UUID primary keys, and Soft Deletes across all entities.
- **Security Engineering**: CSRF protection, XSS escaping, Form Request validation, rate limiting, and custom HTTP security headers (`Content-Security-Policy`, `X-Frame-Options`, `X-XSS-Protection`).
- **Interactive Project Showcase**: Filterable cards and tabbed modal view for Problem Statements, Solutions, Relational Database Schemas, System Architecture, and Live Demos.
- **Technical Blog Engine**: Dynamic search, category & tag filters, and Markdown reader.
- **Protected Admin CMS**: Single-page management panel (`admin` / `password123`) to visually update Projects, Blog Posts, Services, Certificates, and inbox messages with audit logs.
- **SEO & Accessibility**: Schema.org JSON-LD structured data, Open Graph, Twitter Cards, `robots.txt`, and `sitemap.xml`.

---

## 📂 Project Structure

```
d:\websait\
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Resource & Admin Controllers
│   │   ├── Middleware/        # Security Headers & Audit Logging
│   │   └── Requests/          # Strict Form Request Validators
│   ├── Models/                # Eloquent Models (User, Project, BlogPost, etc.)
│   └── Services/              # Business Logic & Service Repository Classes
├── config/                    # Security, App, & Database Configs
├── database/
│   ├── migrations/            # 12 Normalized Database Migrations
│   └── seeders/               # DatabaseSeeder & PortfolioSeeder
├── public/                    # Static Assets (CSS, JS, Images, Robots, Sitemap)
├── resources/views/           # Blade Layouts & View Templates
├── routes/                    # Web & API Rate-Limited Routes
└── tests/                     # PHPUnit / Pest Feature Test Suites
```

---

## 🚀 Quick Setup & Installation

Follow the detailed instructions in [INSTALLATION.md](file:///d:/websait/INSTALLATION.md) and [DEPLOYMENT.md](file:///d:/websait/DEPLOYMENT.md).

```bash
# 1. Clone repository & install dependencies
composer install
npm install

# 2. Setup environment variables
cp .env.example .env
php artisan key:generate

# 3. Run database migrations & seeders
php artisan migrate --seed

# 4. Start local development server
php artisan serve
```

---

## 📄 License & Ownership

Created for **Ahmed Mahmoud Ali Al-Faqih** © 2026. All rights reserved.
