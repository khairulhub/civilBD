#!/usr/bin/env bash
# ============================================================
#  BuildHome BD - Auto Setup Script for Linux / macOS
#  Run: chmod +x setup.sh && ./setup.sh
#
#  This script will:
#    1. Check if PHP is installed (and correct version)
#    2. Install PHP 8.1+ if missing (via apt/brew)
#    3. Install required PHP extensions
#    4. Install Composer if missing
#    5. Run composer install
#    6. Configure .env file
#    7. Set proper permissions
#    8. Run database migrations & seed
#    9. Start the development server
# ============================================================

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
REQUIRED_PHP="8.1"
REQUIRED_EXT=("mbstring" "openssl" "pdo" "pdo_mysql" "tokenizer" "xml" "ctype" "json" "bcmath" "fileinfo" "gd" "curl" "zip")

echo ""
echo "============================================================"
echo "  BuildHome BD - Auto Setup (Linux/macOS)"
echo "============================================================"
echo ""

# Detect OS
detect_os() {
    if [[ "$OSTYPE" == "darwin"* ]]; then
        echo "macos"
    elif [ -f /etc/debian_version ]; then
        echo "debian"
    elif [ -f /etc/redhat-release ]; then
        echo "rhel"
    elif [ -f /etc/arch-release ]; then
        echo "arch"
    else
        echo "unknown"
    fi
}

OS=$(detect_os)
echo -e "${BLUE}[*]${NC} Detected OS: ${OS}"
echo ""

# ---- Step 1: Check / Install PHP ----
echo -e "${BLUE}[1/9]${NC} Checking PHP installation..."

check_php_version() {
    if command -v php &>/dev/null; then
        CURRENT=$(php -r "echo PHP_VERSION;" 2>/dev/null)
        echo -e "  ${GREEN}[*]${NC} PHP found: ${CURRENT}"
        if php -r "exit(version_compare(PHP_VERSION, '${REQUIRED_PHP}', '>=') ? 0 : 1);" 2>/dev/null; then
            echo -e "  ${GREEN}[OK]${NC} Version is compatible (>= ${REQUIRED_PHP})"
            return 0
        else
            echo -e "  ${YELLOW}[WARN]${NC} PHP version too old. Need >= ${REQUIRED_PHP}. Will upgrade."
            return 1
        fi
    else
        echo -e "  ${YELLOW}[WARN]${NC} PHP is NOT installed."
        return 1
    fi
}

install_php() {
    echo -e "  ${BLUE}[*]${NC} Installing PHP ${REQUIRED_PHP}..."
    case $OS in
        debian)
            sudo apt-get update -qq
            sudo apt-get install -y -qq lsb-release ca-certificates apt-transport-https software-properties-common curl wget unzip git 2>/dev/null || true
            
            # Try to add ondrej PPA (Ubuntu)
            if command -v add-apt-repository &>/dev/null; then
                sudo add-apt-repository -y ppa:ondrej/php 2>/dev/null || true
                sudo apt-get update -qq
            fi
            
            # Install PHP and extensions
            sudo apt-get install -y -qq php${REQUIRED_PHP} \
                php${REQUIRED_PHP}-cli \
                php${REQUIRED_PHP}-common \
                php${REQUIRED_PHP}-mysql \
                php${REQUIRED_PHP}-mbstring \
                php${REQUIRED_PHP}-xml \
                php${REQUIRED_PHP}-gd \
                php${REQUIRED_PHP}-curl \
                php${REQUIRED_PHP}-zip \
                php${REQUIRED_PHP}-bcmath \
                php${REQUIRED_PHP}-intl \
                php${REQUIRED_PHP}-sqlite3 \
                php${REQUIRED_PHP}-readline 2>/dev/null
            
            # If specific version failed, try default php
            if ! command -v php &>/dev/null; then
                echo -e "  ${YELLOW}[INFO]${NC} Trying default PHP package..."
                sudo apt-get install -y -qq php php-cli php-common php-mysql php-mbstring php-xml php-gd php-curl php-zip php-bcmath php-intl
            fi
            ;;
        rhel)
            sudo dnf install -y epel-release || sudo yum install -y epel-release 2>/dev/null
            sudo dnf install -y https://rpms.remirepo.net/enterprise/remi-release-8.rpm || true
            sudo dnf module reset php -y 2>/dev/null || true
            sudo dnf module enable php:remi-8.1 -y 2>/dev/null || true
            sudo dnf install -y php php-cli php-common php-mysqlnd php-mbstring php-xml php-gd php-curl php-zip php-bcmath php-intl php-pdo
            ;;
        macos)
            if ! command -v brew &>/dev/null; then
                echo -e "  ${BLUE}[*]${NC} Installing Homebrew..."
                /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
            fi
            brew install php@${REQUIRED_PHP}
            brew link --force php@${REQUIRED_PHP}
            ;;
        arch)
            sudo pacman -S --noconfirm php php-gd php-intl
            sudo sed -i 's/;extension=gd/extension=gd/g' /etc/php/php.ini
            sudo sed -i 's/;extension=pdo_mysql/extension=pdo_mysql/g' /etc/php/php.ini
            sudo sed -i 's/;extension=zip/extension=zip/g' /etc/php/php.ini
            sudo sed -i 's/;extension=bcmath/extension=bcmath/g' /etc/php/php.ini
            sudo sed -i 's/;extension=curl/extension=curl/g' /etc/php/php.ini
            sudo sed -i 's/;extension=intl/extension=intl/g' /etc/php/php.ini
            ;;
        *)
            echo -e "  ${RED}[ERROR]${NC} Unsupported OS. Please install PHP manually."
            echo "  Visit: https://www.php.net/manual/en/install.php"
            exit 1
            ;;
    esac
}

if ! check_php_version; then
    install_php
    if ! check_php_version; then
        echo -e "  ${RED}[ERROR]${NC} PHP installation failed."
        exit 1
    fi
fi
echo ""

# ---- Step 2: Check / Install PHP Extensions ----
echo -e "${BLUE}[2/9]${NC} Checking PHP extensions..."

MISSING_EXT=()
for ext in "${REQUIRED_EXT[@]}"; do
    if php -m 2>/dev/null | grep -iq "^${ext}$"; then
        echo -e "  ${GREEN}[OK]${NC}       ${ext}"
    else
        echo -e "  ${YELLOW}[MISSING]${NC} ${ext}"
        MISSING_EXT+=("$ext")
    fi
done

if [ ${#MISSING_EXT[@]} -ne 0 ]; then
    echo ""
    echo -e "  ${YELLOW}[*]${NC} Installing missing extensions..."
    
    case $OS in
        debian)
            for ext in "${MISSING_EXT[@]}"; do
                case $ext in
                    pdo_mysql) pkg="php${REQUIRED_PHP}-mysql" ;;
                    gd) pkg="php${REQUIRED_PHP}-gd" ;;
                    curl) pkg="php${REQUIRED_PHP}-curl" ;;
                    zip) pkg="php${REQUIRED_PHP}-zip" ;;
                    mbstring) pkg="php${REQUIRED_PHP}-mbstring" ;;
                    xml) pkg="php${REQUIRED_PHP}-xml" ;;
                    bcmath) pkg="php${REQUIRED_PHP}-bcmath" ;;
                    intl) pkg="php${REQUIRED_PHP}-intl" ;;
                    pdo) pkg="php${REQUIRED_PHP}-common" ;;
                    openssl) pkg="php${REQUIRED_PHP}-common" ;;
                    ctype) pkg="php${REQUIRED_PHP}-common" ;;
                    fileinfo) pkg="php${REQUIRED_PHP}-common" ;;
                    json) pkg="php${REQUIRED_PHP}-common" ;;
                    tokenizer) pkg="php${REQUIRED_PHP}-common" ;;
                    *) pkg="php${REQUIRED_PHP}-${ext}" ;;
                esac
                echo -e "    ${BLUE}[*]${NC} Installing ${pkg}..."
                sudo apt-get install -y -qq "$pkg" 2>/dev/null || \
                sudo apt-get install -y -qq "php-${ext}" 2>/dev/null || \
                echo -e "    ${YELLOW}[SKIP]${NC} Could not install ${ext} (may be built-in)"
            done
            ;;
        rhel)
            for ext in "${MISSING_EXT[@]}"; do
                sudo dnf install -y php-${ext} 2>/dev/null || \
                echo -e "    ${YELLOW}[SKIP]${NC} Could not install ${ext}"
            done
            ;;
        macos)
            echo -e "    ${YELLOW}[INFO]${NC} On macOS, try reinstalling PHP: brew reinstall php@${REQUIRED_PHP}"
            ;;
        arch)
            # Already handled during install
            ;;
    esac
    
    PHP_INI=$(php -r "echo php_ini_loaded_file();" 2>/dev/null)
    if [ -n "$PHP_INI" ] && [ -f "$PHP_INI" ]; then
        echo -e "  ${BLUE}[*]${NC} Enabling extensions in php.ini..."
        for ext in "${MISSING_EXT[@]}"; do
            if grep -q "^;extension=${ext}" "$PHP_INI" 2>/dev/null || grep -q "^;extension=${ext}.so" "$PHP_INI" 2>/dev/null; then
                sudo sed -i "s/^;extension=${ext}/extension=${ext}/g" "$PHP_INI" 2>/dev/null || \
                sudo sed -i "s/^;extension=${ext}.so/extension=${ext}.so/g" "$PHP_INI" 2>/dev/null || true
                echo -e "    ${GREEN}[ENABLED]${NC} ${ext}"
            fi
        done
    fi
    
    echo -e "  ${BLUE}[*]${NC} Re-checking extensions..."
    STILL_MISSING=0
    for ext in "${REQUIRED_EXT[@]}"; do
        if php -m 2>/dev/null | grep -iq "^${ext}$"; then
            echo -e "  ${GREEN}[OK]${NC}       ${ext}"
        else
            echo -e "  ${RED}[STILL MISSING]${NC} ${ext}"
            STILL_MISSING=$((STILL_MISSING+1))
        fi
    done
    
    if [ $STILL_MISSING -ne 0 ]; then
        echo ""
        echo -e "  ${YELLOW}[WARN]${NC} Some extensions could not be installed automatically."
        echo "  Please install them manually and run this script again."
    fi
fi
echo ""

# ---- Step 3: Run PHP Requirements Check ----
echo -e "${BLUE}[3/9]${NC} Running PHP requirements check..."
if [ -f "check-system.php" ]; then
    php check-system.php --force || true
else
    echo -e "  ${YELLOW}[SKIP]${NC} check-system.php not found"
fi
echo ""

# ---- Step 4: Install Composer ----
echo -e "${BLUE}[4/9]${NC} Checking Composer..."

if command -v composer &>/dev/null; then
    echo -e "  ${GREEN}[OK]${NC} Composer found:"
    composer --version | head -1
    COMPOSER_CMD="composer"
elif [ -f "composer.phar" ]; then
    echo -e "  ${GREEN}[OK]${NC} composer.phar found in project directory."
    COMPOSER_CMD="php composer.phar"
else
    echo -e "  ${YELLOW}[WARN]${NC} Composer NOT installed. Installing..."
    
    EXPECTED_SIG="$(curl -fsSL https://composer.github.io/installer.sig 2>/dev/null)"
    curl -fsSL https://getcomposer.org/installer -o composer-setup.php 2>/dev/null
    
    if [ -f "composer-setup.php" ]; then
        ACTUAL_SIG="$(php -r "echo hash_file('sha384', 'composer-setup.php');")"
        
        if [ "$EXPECTED_SIG" = "$ACTUAL_SIG" ]; then
            php composer-setup.php --quiet 2>/dev/null
            rm -f composer-setup.php
            
            if [ -f "composer.phar" ]; then
                echo -e "  ${GREEN}[OK]${NC} Composer downloaded."
                
                if [ -w /usr/local/bin ]; then
                    mv composer.phar /usr/local/bin/composer
                    chmod +x /usr/local/bin/composer
                    COMPOSER_CMD="composer"
                    echo -e "  ${GREEN}[OK]${NC} Installed globally to /usr/local/bin/composer"
                else
                    sudo mv composer.phar /usr/local/bin/composer 2>/dev/null
                    sudo chmod +x /usr/local/bin/composer 2>/dev/null
                    if command -v composer &>/dev/null; then
                        COMPOSER_CMD="composer"
                        echo -e "  ${GREEN}[OK]${NC} Installed globally"
                    else
                        COMPOSER_CMD="php composer.phar"
                        echo -e "  ${YELLOW}[INFO]${NC} Using local composer.phar"
                    fi
                fi
            else
                echo -e "  ${RED}[ERROR]${NC} Composer installation failed."
                exit 1
            fi
        else
            echo -e "  ${RED}[ERROR]${NC} Composer installer signature mismatch."
            rm -f composer-setup.php
            exit 1
        fi
    else
        echo -e "  ${RED}[ERROR]${NC} Could not download Composer installer."
        echo "  Please install manually: https://getcomposer.org/download/"
        exit 1
    fi
fi
echo ""

# ---- Step 5: Composer Install ----
echo -e "${BLUE}[5/9]${NC} Running composer install..."
$COMPOSER_CMD install --no-interaction --prefer-dist
if [ $? -ne 0 ]; then
    echo -e "  ${RED}[ERROR]${NC} composer install failed."
    exit 1
fi
echo -e "  ${GREEN}[OK]${NC} Dependencies installed."
echo ""

# ---- Step 6: Configure Environment ----
echo -e "${BLUE}[6/9]${NC} Configuring environment..."

if [ ! -f ".env" ]; then
    if [ -f ".env.example" ]; then
        cp .env.example .env
        echo -e "  ${GREEN}[OK]${NC} Created .env from .env.example"
    else
        echo -e "  ${YELLOW}[WARN]${NC} .env.example not found"
    fi
else
    echo -e "  ${GREEN}[OK]${NC} .env already exists"
fi

if [ -f "artisan" ]; then
    echo -e "  ${BLUE}[*]${NC} Generating application key..."
    php artisan key:generate --force 2>&1 | head -2
else
    echo -e "  ${YELLOW}[WARN]${NC} artisan not found"
fi
echo ""

# ---- Step 7: Set Permissions ----
echo -e "${BLUE}[7/9]${NC} Setting permissions..."

mkdir -p storage/app/public
mkdir -p storage/framework/cache/data
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache
mkdir -p public/uploads/products
mkdir -p public/uploads/projects
mkdir -p public/uploads/settings
echo -e "  ${GREEN}[OK]${NC} Directories created"

if [ "$OS" = "macos" ]; then
    chmod -R 755 storage bootstrap/cache public/uploads
    echo -e "  ${GREEN}[OK]${NC} Permissions set (755)"
else
    WEB_USER="www-data"
    if id -u nginx &>/dev/null 2>&1; then
        WEB_USER="nginx"
    elif id -u apache &>/dev/null 2>&1; then
        WEB_USER="apache"
    fi
    
    if [ "$(id -u)" = "0" ]; then
        chown -R $WEB_USER:$WEB_USER storage bootstrap/cache public/uploads
        chmod -R 775 storage bootstrap/cache public/uploads
        echo -e "  ${GREEN}[OK]${NC} Permissions set (775, owner: ${WEB_USER})"
    else
        chmod -R 775 storage bootstrap/cache public/uploads 2>/dev/null || true
        echo -e "  ${YELLOW}[INFO]${NC} Run as root for proper ownership:"
        echo "    sudo chown -R ${WEB_USER}:${WEB_USER} storage bootstrap/cache"
        echo "    sudo chmod -R 775 storage bootstrap/cache"
    fi
fi
echo ""

# ---- Step 8: Database Setup ----
echo -e "${BLUE}[8/9]${NC} Database setup..."

echo -e "  ${BLUE}[*]${NC} Clearing caches..."
php artisan config:clear 2>/dev/null || true
php artisan cache:clear 2>/dev/null || true
php artisan view:clear 2>/dev/null || true

echo -e "  ${BLUE}[*]${NC} Running migrations..."
echo -e "  ${YELLOW}[NOTE]${NC} Make sure MySQL is running and .env credentials are correct."
echo "  Press Enter to continue, or Ctrl+C to abort..."
read -r

php artisan migrate --force 2>&1
if [ $? -eq 0 ]; then
    echo -e "  ${GREEN}[OK]${NC} Migrations complete"
    
    echo -e "  ${BLUE}[*]${NC} Seeding database..."
    php artisan db:seed --force 2>&1
    if [ $? -eq 0 ]; then
        echo -e "  ${GREEN}[OK]${NC} Database seeded"
    else
        echo -e "  ${YELLOW}[WARN]${NC} Seeding failed. Run later: php artisan db:seed"
    fi
else
    echo -e "  ${YELLOW}[WARN]${NC} Migration failed. Check database config in .env"
    echo "  Run later: php artisan migrate"
fi

php artisan storage:link 2>/dev/null || true
echo ""

# ---- Step 9: Complete ----
echo -e "${BLUE}[9/9]${NC} Setup Complete!"
echo ""
echo "============================================================"
echo "  SETUP FINISHED SUCCESSFULLY!"
echo "============================================================"
echo ""
echo "  To start the development server:"
echo "    php artisan serve"
echo ""
echo "  Then open: http://localhost:8000"
echo ""
echo "  Default logins:"
echo "    Admin:    admin@buildhome.com / password"
echo "    Staff:    engineer@buildhome.com / password"
echo "    Dealer:   dealer@buildhome.com / password"
echo ""
echo "  Useful commands:"
echo "    php artisan serve              # Start dev server"
echo "    php artisan migrate            # Run migrations"
echo "    php artisan db:seed            # Seed database"
echo "    php artisan migrate:fresh --seed  # Reset & reseed"
echo "    php artisan tinker             # Interactive shell"
echo "    php artisan route:list         # List all routes"
echo ""
echo "============================================================"
echo ""

read -p "Start the development server now? (y/n) " -n 1 -r
echo ""
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan serve
fi

exit 0
