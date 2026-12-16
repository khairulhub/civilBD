# BuildHome BD - Installation Guide

Complete Real Estate & Construction Platform built with Laravel 10 + MySQL.

## Quick Start (Automated)

### Windows
1. Download the project files
2. Double-click `setup.bat`
3. The script will automatically:
   - Check if PHP 8.1+ is installed
   - Download and install PHP if missing
   - Enable required PHP extensions
   - Install Composer
   - Install all project dependencies
   - Configure the environment
   - Run database migrations
   - Start the server

### Linux / macOS
```bash
# Open terminal in the project folder
chmod +x setup.sh
./setup.sh
```

The script will automatically:
- Install PHP 8.1+ via apt (Ubuntu/Debian), dnf (Fedora/RHEL), brew (macOS), or pacman (Arch)
- Install all required PHP extensions (mbstring, pdo_mysql, gd, curl, zip, etc.)
- Install Composer globally
- Run composer install
- Configure .env file
- Set proper file permissions
- Run migrations and seeders

---

## Manual Installation

If the automated scripts don't work, follow these steps:

### Step 1: Install PHP 8.1+

**Windows:**
- Download from https://windows.php.net/download/
- Choose "Non Thread Safe" x64 version
- Extract to `C:\php`
- Add `C:\php` to your PATH environment variable
- OR use XAMPP: https://www.apachefriends.org/

**Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install php8.1 php8.1-cli php8.1-common php8.1-mysql \
    php8.1-mbstring php8.1-xml php8.1-gd php8.1-curl php8.1-zip \
    php8.1-bcmath php8.1-intl
```

**macOS:**
```bash
brew install php@8.1
brew link --force php@8.1
```

**Fedora/RHEL:**
```bash
sudo dnf install php php-cli php-common php-mysqlnd php-mbstring \
    php-xml php-gd php-curl php-zip php-bcmath php-intl php-pdo
```

### Step 2: Install Composer

**Windows:**
Download and run: https://getcomposer.org/Composer-Setup.exe

**Linux/macOS:**
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### Step 3: Install MySQL

**Windows:** Install via XAMPP or download from https://dev.mysql.com/downloads/

**Linux:**
```bash
sudo apt install mysql-server
sudo mysql_secure_installation
```

**macOS:**
```bash
brew install mysql
brew services start mysql
```

### Step 4: Configure Project

```bash
# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create database
mysql -u root -p -e "CREATE DATABASE buildhome_bd;"

# Edit .env with your database credentials
# DB_DATABASE=buildhome_bd
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Create storage link
php artisan storage:link
```

### Step 5: Start the Server

```bash
php artisan serve
```

Open http://localhost:8000 in your browser.

---

## System Requirements

| Requirement | Minimum | Recommended |
|-------------|---------|-------------|
| PHP | 8.1 | 8.2+ |
| MySQL | 5.7 | 8.0+ |
| Composer | 2.0 | Latest |
| Memory | 512MB | 1GB+ |

### Required PHP Extensions
- mbstring
- openssl
- pdo
- pdo_mysql
- tokenizer
- xml
- ctype
- json
- bcmath
- fileinfo
- gd (or imagick)
- curl
- zip

### Optional PHP Extensions
- intl (recommended)
- opcache (for performance)
- redis (if using Redis cache)

You can check your system with:
```bash
php check-system.php
```

---

## Default Login Credentials

After seeding the database, you can log in with:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@buildhome.com | password |
| Engineer/Staff | engineer@buildhome.com | password |
| Dealer | dealer@buildhome.com | password |
| Customer | customer@buildhome.com | password |
| Client | client@buildhome.com | password |

---

## Login Portals

- **User Portal:** http://localhost:8000/login
- **Admin Portal:** http://localhost:8000/admin/login
- **Staff Portal:** http://localhost:8000/staff/login

---

## Deploying to Shared Hosting (cPanel)

1. Run `composer install --optimize-autoloader --no-dev` locally
2. Upload all files to your hosting `public_html` or a subfolder
3. Move everything from `public/` to your web root
4. Edit `index.php` paths:
   ```php
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   ```
5. Create MySQL database via cPanel
6. Update `.env` with hosting database credentials
7. Run migrations: `php artisan migrate --force`
8. Set `APP_ENV=production` and `APP_DEBUG=false`

---

## Useful Commands

```bash
# Development
php artisan serve              # Start dev server
php artisan tinker             # Interactive shell
php artisan route:list         # List all routes

# Database
php artisan migrate            # Run migrations
php artisan db:seed            # Seed database
php artisan migrate:fresh --seed  # Reset everything

# Cache
php artisan config:cache       # Cache config
php artisan route:cache        # Cache routes
php artisan view:cache         # Cache views
php artisan optimize           # Optimize all
php artisan config:clear       # Clear config cache

# Backup
php artisan backup:run         # Create backup
php artisan backup:clean       # Clean old backups
```

---

## Troubleshooting

### PHP not found
- **Windows:** Ensure PHP is in your PATH. Restart terminal after adding.
- **Linux:** Run `which php` to verify installation.

### Composer not found
- Run `composer diagnose` to check installation
- Reinstall from https://getcomposer.org/download/

### Database connection failed
- Ensure MySQL is running: `sudo systemctl status mysql`
- Check credentials in `.env`
- Verify database exists: `mysql -u root -p -e "SHOW DATABASES;"`

### Permission denied (Linux)
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Blank page / 500 error
```bash
php artisan config:clear
php artisan cache:clear
php artisan key:generate
chmod -R 775 storage bootstrap/cache
```

---

## Files Overview

| File | Purpose |
|------|---------|
| `setup.bat` | Windows auto-installer |
| `setup.sh` | Linux/macOS auto-installer |
| `start-server.bat` | Windows server starter |
| `start-server.sh` | Linux/macOS server starter |
| `check-system.php` | System requirements checker |
| `.env.example` | Environment template |

---

## Support

For issues, check:
1. Run `php check-system.php` to verify requirements
2. Check `storage/logs/laravel.log` for errors
3. Ensure all PHP extensions are enabled

## Troubleshooting: Images not showing

1. Demo images live in `public/demo/` and are served relative to your app URL — no internet needed.
2. Uploaded images (avatars, product uploads) are served from `storage/app/public`:
   - Run `php artisan storage:link` once (creates `public/storage` symlink), AND
   - If you are on Windows/Laragon and the symlink fails, the app also has a built-in
     `/storage/{path}` fallback route, so uploads still display without the symlink.
3. Re-seed after pulling: `php artisan db:seed` (seeder is idempotent — it truncates and re-inserts).
