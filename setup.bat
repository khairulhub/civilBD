@echo off
REM ============================================================
REM  BuildHome BD - Auto Setup Script for Windows
REM  Run: setup.bat
REM
REM  This script will:
REM    1. Check if PHP is installed (and correct version)
REM    2. Download and install PHP if missing
REM    3. Enable required PHP extensions
REM    4. Install Composer if missing
REM    5. Run composer install
REM    6. Configure .env file
REM    7. Run database migrations
REM    8. Start the development server
REM ============================================================

setlocal enabledelayedexpansion
title BuildHome BD - Auto Setup

echo.
echo ============================================================
echo   BuildHome BD - Auto Setup (Windows)
echo ============================================================
echo.

REM ---- Configuration ----
set "REQUIRED_PHP=8.1"
set "PHP_VERSION=8.1.29"
set "PHP_URL=https://windows.php.net/downloads/releases/php-%PHP_VERSION%-nts-Win32-vs16-x64.zip"
set "PHP_DIR=%CD%\php"
set "COMPOSER_URL=https://getcomposer.org/installer"
set "COMPOSER_SETUP_URL=https://getcomposer.org/Composer-Setup.exe"

REM ---- Step 1: Check PHP ----
echo [1/8] Checking PHP installation...
where php >nul 2>&1
if %ERRORLEVEL%==0 (
    echo   PHP found in PATH.
    php -v 2>&1 | findstr /R "PHP [0-9]" > phpversion.tmp
    set /p PHP_INSTALLED=<phpversion.tmp
    del phpversion.tmp >nul 2>&1
    echo   !PHP_INSTALLED!
    
    REM Check version
    php -r "echo version_compare(PHP_VERSION, '%REQUIRED_PHP%', '>=') ? 'OK' : 'OLD';" > phpver.tmp 2>&1
    set /p PHP_VER_CHECK=<phpver.tmp
    del phpver.tmp >nul 2>&1
    if "!PHP_VER_CHECK!"=="OK" (
        echo   STATUS: PHP version is compatible.
        set "PHP_OK=1"
    ) else (
        echo   STATUS: PHP version is too old. Will download newer version.
        set "PHP_OK=0"
    )
) else (
    echo   PHP NOT found in PATH.
    set "PHP_OK=0"
)

REM ---- Step 2: Download PHP if needed ----
if "!PHP_OK!"=="0" (
    echo.
    echo [2/8] Downloading PHP %PHP_VERSION%...
    
    if exist "%PHP_DIR%\php.exe" (
        echo   PHP already downloaded at %PHP_DIR%
        set "PATH=%PHP_DIR%;%PATH%"
    ) else (
        echo   Downloading from: %PHP_URL%
        
        REM Try with PowerShell
        powershell -Command "try { [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; $ProgressPreference = 'SilentlyContinue'; Invoke-WebRequest -Uri '%PHP_URL%' -OutFile 'php.zip' -UseBasicParsing; Write-Host 'Download complete.' } catch { Write-Host $_.Exception.Message; exit 1 }"
        
        if exist "php.zip" (
            echo   Extracting PHP...
            powershell -Command "$ProgressPreference = 'SilentlyContinue'; Expand-Archive -Path 'php.zip' -DestinationPath '%PHP_DIR%' -Force"
            del php.zip >nul 2>&1
            
            if exist "%PHP_DIR%\php.exe" (
                echo   PHP installed at %PHP_DIR%
                
                REM Create php.ini
                if exist "%PHP_DIR%\php.ini-development" (
                    copy "%PHP_DIR%\php.ini-development" "%PHP_DIR%\php.ini" >nul
                    echo   Created php.ini from development template.
                )
                
                REM Add PHP to PATH for this session
                set "PATH=%PHP_DIR%;%PATH%"
                set "PHP_OK=1"
                
                REM Also add to user PATH permanently
                powershell -Command "[Environment]::SetEnvironmentVariable('Path', [Environment]::GetEnvironmentVariable('Path', 'User') + ';%PHP_DIR%', 'User')"
                echo   Added PHP to your User PATH (restart terminal for global access).
            ) else (
                echo   ERROR: Failed to extract PHP.
                echo   Please install PHP manually from https://windows.php.net/download/
                pause
                exit /b 1
            )
        ) else (
            echo   ERROR: Failed to download PHP.
            echo   Please install PHP manually from https://windows.php.net/download/
            echo   Or use XAMPP: https://www.apachefriends.org/
            pause
            exit /b 1
        )
    )
) else (
    echo   Skipping download - PHP already installed.
)

REM Verify PHP works
php -v >nul 2>&1
if %ERRORLEVEL% neq 0 (
    echo   ERROR: PHP is not working correctly.
    pause
    exit /b 1
)

REM ---- Step 3: Enable PHP Extensions ----
echo.
echo [3/8] Checking and enabling PHP extensions...

REM Find php.ini location
for /f "tokens=*" %%i in ('php -r "echo php_ini_loaded_file();" 2^>nul') do set "PHP_INI=%%i"

if "!PHP_INI!"=="" (
    for /f "tokens=*" %%i in ('php -r "echo str_replace('php.ini','',php_ini_scanned_files());" 2^>nul') do set "PHP_INI=%%i"
)

if exist "!PHP_INI!" (
    echo   php.ini location: !PHP_INI!
    echo   Enabling required extensions...
    
    REM Enable extensions by uncommenting
    set "EXTENSIONS_TO_ENABLE=extension=mbstring extension=openssl extension=pdo_mysql extension=gd extension=curl extension=zip extension=fileinfo extension=bcmath"
    
    for %%e in (mbstring openssl pdo_mysql gd curl zip fileinfo bcmath intl xml ctype) do (
        findstr /C:";extension=%%e" "!PHP_INI!" >nul 2>&1
        if !ERRORLEVEL!==0 (
            REM Uncomment the extension
            powershell -Command "(Get-Content '!PHP_INI!') -replace ';extension=%%e', 'extension=%%e' | Set-Content '!PHP_INI!'"
            echo   [ENABLED] %%e
        ) else (
            findstr /C:"extension=%%e" "!PHP_INI!" >nul 2>&1
            if !ERRORLEVEL!==0 (
                echo   [OK]       %%e
            ) else (
                echo   [SKIP]     %%e ^(not in php.ini^)
            )
        )
    )
    
    REM Enable extension_dir
    findstr /C:";extension_dir" "!PHP_INI!" >nul 2>&1
    if !ERRORLEVEL!==0 (
        powershell -Command "(Get-Content '!PHP_INI!') -replace ';extension_dir = \"ext\"', 'extension_dir = \"ext\"' | Set-Content '!PHP_INI!'"
        echo   [ENABLED] extension_dir
    )
) else (
    echo   WARNING: Could not find php.ini. Extensions may not be configured.
)

REM Run the PHP requirements checker
echo   Running PHP requirements check...
php check-system.php --force

REM ---- Step 4: Install Composer ----
echo.
echo [4/8] Checking Composer installation...

where composer >nul 2>&1
if %ERRORLEVEL%==0 (
    echo   Composer found:
    composer --version
    set "COMPOSER_OK=1"
) else (
    if exist "composer.phar" (
        echo   composer.phar found in project directory.
        set "COMPOSER_OK=1"
    ) else (
        echo   Composer NOT found. Installing...
        
        REM Try downloading composer.phar
        echo   Downloading Composer installer...
        powershell -Command "try { [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; $ProgressPreference = 'SilentlyContinue'; Invoke-WebRequest -Uri '%COMPOSER_URL%' -OutFile 'composer-setup.php' -UseBasicParsing } catch { Write-Host $_.Exception.Message }"
        
        if exist "composer-setup.php" (
            echo   Running Composer installer...
            php composer-setup.php --quiet 2>nul
            if exist "composer.phar" (
                echo   Composer installed locally as composer.phar
                
                REM Try to make it global
                echo   Installing globally...
                where composer >nul 2>&1 || (
                    REM Create a composer.bat wrapper
                    (
                        echo @echo off
                        echo php "%CD%\composer.phar" %%*
                    ) > composer.bat
                    set "PATH=%CD%;%PATH%"
                    echo   Created composer.bat in project directory.
                )
                
                del composer-setup.php >nul 2>&1
                set "COMPOSER_OK=1"
            ) else (
                echo   ERROR: Failed to install Composer.
                echo   Please install manually from https://getcomposer.org/download/
                pause
                exit /b 1
            )
        ) else (
            echo   ERROR: Could not download Composer.
            echo   Please install manually from https://getcomposer.org/Composer-Setup.exe
            pause
            exit /b 1
        )
    )
)

REM ---- Step 5: Composer Install ----
echo.
echo [5/8] Running composer install...

if exist "composer.phar" (
    php composer.phar install --no-interaction --prefer-dist 2>&1
) else (
    composer install --no-interaction --prefer-dist 2>&1
)

if %ERRORLEVEL% neq 0 (
    echo   ERROR: composer install failed.
    pause
    exit /b 1
)
echo   Dependencies installed successfully.

REM ---- Step 6: Configure Environment ----
echo.
echo [6/8] Configuring environment...

if not exist ".env" (
    if exist ".env.example" (
        copy .env.example .env >nul
        echo   Created .env from .env.example
    ) else (
        echo   WARNING: .env.example not found.
    )
) else (
    echo   .env file already exists.
)

REM Generate APP_KEY
echo   Generating application key...
if exist "artisan" (
    php artisan key:generate --force 2>&1
) else (
    echo   WARNING: artisan not found. Skipping key generation.
)

REM ---- Step 7: Database Setup ----
echo.
echo [7/8] Setting up database...

REM Create storage directories
echo   Creating storage directories...
if not exist "storage\app\public" mkdir "storage\app\public"
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\logs" mkdir "storage\logs"
if not exist "bootstrap\cache" mkdir "bootstrap\cache"
if not exist "public\uploads" mkdir "public\uploads"
if not exist "public\uploads\products" mkdir "public\uploads\products"
if not exist "public\uploads\projects" mkdir "public\uploads\projects"
if not exist "public\uploads\settings" mkdir "public\uploads\settings"
echo   Storage directories created.

REM Clear and cache config
echo   Optimizing application...
php artisan config:clear 2>nul
php artisan cache:clear 2>nul
php artisan view:clear 2>nul

REM Run migrations
echo.
echo   Running database migrations...
echo   NOTE: Make sure MySQL is running and credentials in .env are correct.
echo   Press any key to continue with migration, or Ctrl+C to abort...
pause >nul

php artisan migrate --force 2>&1
if %ERRORLEVEL% neq 0 (
    echo   WARNING: Migration had issues. Check your database configuration in .env
    echo   You can run migrations later with: php artisan migrate
) else (
    echo   Migrations completed.
    
    REM Seed database
    echo   Seeding database...
    php artisan db:seed --force 2>&1
    if %ERRORLEVEL% neq 0 (
        echo   WARNING: Seeding had issues. You can seed later with: php artisan db:seed
    ) else (
        echo   Database seeded successfully.
    )
)

REM Create storage link
php artisan storage:link 2>nul

REM ---- Step 8: Start Server ----
echo.
echo [8/8] Setup Complete!
echo.
echo ============================================================
echo   Setup finished successfully!
echo ============================================================
echo.
echo   To start the development server, run:
echo     start-server.bat
echo   Or:
echo     php artisan serve
echo.
echo   Then open: http://localhost:8000
echo.
echo   Default admin login:
echo     Email: admin@buildhome.com
echo     Password: password
echo.
echo   Default staff login:
echo     Email: engineer@buildhome.com
echo     Password: password
echo.
echo ============================================================
echo.
echo   Press any key to start the server now, or close to exit.
pause >nul

php artisan serve
pause
