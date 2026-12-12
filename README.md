# BuildHome BD — Laravel (PHP/MySQL)

Complete Real Estate & Construction Platform built with Laravel 10, MySQL, Blade templates, and Tailwind CSS.

## ONE-CLICK AUTO SETUP (NEW!)

Just run ONE file and it will automatically check, download, install, and configure everything:

### Windows
```
Double-click: setup.bat
```
The script will:
1. Check if PHP 8.1+ is installed (download & install if missing)
2. Enable all required PHP extensions (mbstring, pdo_mysql, gd, curl, zip, etc.)
3. Install Composer (download & configure if missing)
4. Run `composer install`
5. Create `.env` file and generate app key
6. Run database migrations & seeders
7. Start the development server

### Linux / macOS
```bash
chmod +x setup.sh
./setup.sh
```
Supports Ubuntu/Debian (apt), Fedora/RHEL (dnf), macOS (brew), Arch (pacman).

### Check System Requirements Only
```bash
php check-system.php
```
Checks PHP version, extensions, writable directories, and Composer — shows what needs fixing.

### Start Server (after setup)
```
Windows:   start-server.bat
Linux/Mac: ./start-server.sh
```

See **[INSTALL.md](INSTALL.md)** for full installation guide, troubleshooting, and cPanel deployment.

---

## Manual Quick Start (if auto-setup is not used)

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

## Demo Logins (password: password)

| Portal | URL | Email |
|--------|-----|-------|
| User | /login | customer@buildhome.com |
| Admin | /admin/login | admin@buildhome.com |
| Staff | /staff/login | engineer@buildhome.com |
| Staff | /staff/login | dealer@buildhome.com |

## Features

- Public website with house image hero, shop, clickable project details
- 3 separate login portals (user/admin/staff)
- Role-based dashboards (customer/client/engineer/dealer/admin)
- Admin panel with 15 sections including Site Settings & Backup System
- PDF reports with company header + privacy policy + signature
- Dealer/reseller system with commission tracking
- 20 database tables, 20 models, 14 controllers, 54 Blade views

## Setup Files

| File | Purpose |
|------|---------|
| `setup.bat` | Windows auto-installer (PHP + Composer + extensions + migrate) |
| `setup.sh` | Linux/macOS auto-installer (apt/dnf/brew/pacman) |
| `check-system.php` | System requirements checker |
| `start-server.bat` | Windows quick server starter |
| `start-server.sh` | Linux/macOS quick server starter |
| `INSTALL.md` | Full installation & deployment guide |

---

## Project Gallery (Sample Projects & Demo Images)

These demo images (same set used in the Next.js/MERN version of this platform) are seeded automatically by `php artisan db:seed` and shown on the public homepage, projects page, project details (with photo gallery) and shop.

### Banani Duplex Villa — 3,200 sq ft, 3 floors (Premium, Completed)
<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800" width="400" alt="Banani Duplex Villa" />

### Gulshan Commercial Tower — 12,000 sq ft, 6 floors (Premium, Ongoing)
<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800" width="400" alt="Gulshan Commercial Tower" />

### Uttara Family Home — 2,200 sq ft, 2 floors (Standard, Completed)
<img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800" width="400" alt="Uttara Family Home" />

### Hero Image
<img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80" width="600" alt="BuildHome BD Hero" />

> Note: two of the original MERN-version demo image URLs were removed from Unsplash (404), so working same-theme replacements are used in the seeder. All other image URLs are exactly the same as the original Next.js version.
