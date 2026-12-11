# BuildHome BD — Laravel (PHP/MySQL)

Complete Real Estate & Construction Platform built with Laravel 10, MySQL, Blade templates, and Tailwind CSS.

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
# Edit .env with your MySQL credentials
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

## Deploy to Shared Hosting (cPanel)

1. Upload all files to `public_html/`
2. Move `public/*` contents to web root
3. Create MySQL database in cPanel
4. Edit `.env` with database credentials
5. Run `php artisan migrate --seed` via SSH or import SQL via phpMyAdmin
6. Set permissions: `chmod -R 755 storage bootstrap/cache`

## Demo Logins (password: 123456)

| Portal | URL | Email |
|--------|-----|-------|
| User | /login | customer@buildhome.com |
| Admin | /admin-login | admin@buildhome.com |
| Staff | /staff-login | engineer@buildhome.com |
| Staff | /staff-login | dealer@buildhome.com |

## Features

- Public website with house image hero, shop, clickable project details
- 3 separate login portals (user/admin/staff)
- Role-based dashboards (customer/client/engineer/dealer/admin)
- Admin panel with 15 sections including Site Settings & Backup System
- PDF reports with company header + privacy policy + signature
- Dealer/reseller system with commission tracking
- 20 database tables, 20 models, 14 controllers, 54 Blade views
