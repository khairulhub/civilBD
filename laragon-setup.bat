@echo off
REM ============================================================
REM  BuildHome BD - Laragon Quick Setup (Windows)
REM  For users who have Laragon installed but Composer/PHP
REM  is not in system PATH.
REM
REM  Run: laragon-setup.bat
REM
REM  This script:
REM    1. Auto-detects Laragon installation path
REM    2. Finds PHP inside Laragon (C:\laragon\bin\php\*)
REM    3. Finds or downloads Composer
REM    4. Runs composer install
REM    5. Configures .env
REM    6. Runs migrations & seed
REM    7. Starts the server
REM ============================================================

setlocal enabledelayedexpansion
title BuildHome BD - Laragon Setup

echo.
echo ============================================================
echo   BuildHome BD - Laragon Quick Setup
echo ============================================================
echo.

REM ---- Step 1: Detect Laragon ----
echo [1/7] Detecting Laragon installation...

set "LARAGON_DIR="
set "LARAGON_FOUND=0"

REM Check common Laragon locations
for %%L in (
    "C:\laragon"
    "D:\laragon"
    "C:\Program Files\laragon"
    "D:\Program Files\laragon"
    "%USERPROFILE%\laragon"
) do (
    if exist %%~L\bin (
        set "LARAGON_DIR=%%~L"
        set "LARAGON_FOUND=1"
    )
)

REM Also check via registry or environment
if "!LARAGON_FOUND!"=="0" (
    REM Ask user for Laragon path
    echo   Laragon not found in common locations.
    echo.
    set /p "LARAGON_DIR=Enter your Laragon install path (e.g. C:\laragon): "
    if exist "!LARAGON_DIR!\bin" (
        set "LARAGON_FOUND=1"
    )
)

if "!LARAGON_FOUND!"=="0" (
    echo.
    echo   ERROR: Laragon not found.
    echo   Please install Laragon from https://laragon.org/download/
    echo   Or run setup.bat which will download PHP standalone.
    pause
    exit /b 1
)

echo   Laragon found: !LARAGON_DIR!
echo.

REM ---- Step 2: Find PHP in Laragon ----
echo [2/7] Finding PHP in Laragon...

set "PHP_DIR="
set "PHP_EXE="

REM Search for PHP versions in Laragon bin folder
if exist "!LARAGON_DIR!\bin\php" (
    REM Find the latest PHP version (sorted by name)
    for /f "tokens=*" %%v in ('dir /b /ad "!LARAGON_DIR!\bin\php" 2^>nul ^| sort /r') do (
        if "!PHP_DIR!"=="" (
            if exist "!LARAGON_DIR!\bin\php\%%v\php.exe" (
                set "PHP_DIR=!LARAGON_DIR!\bin\php\%%v"
                set "PHP_EXE=!LARAGON_DIR!\bin\php\%%v\php.exe"
            )
        )
    )
)

REM Also check usr\bin (some Laragon versions)
if "!PHP_DIR!"=="" (
    if exist "!LARAGON_DIR!\usr\bin\php.exe" (
        set "PHP_DIR=!LARAGON_DIR!\usr\bin"
        set "PHP_EXE=!LARAGON_DIR!\usr\bin\php.exe"
    )
)

if "!PHP_EXE!"=="" (
    echo   ERROR: PHP not found in Laragon.
    echo   Please install PHP via Laragon:
    echo     1. Right-click Laragon tray icon
    echo     2. PHP ^> Version ^> Select a PHP version
    echo   Or download PHP from https://windows.php.net/download/
    pause
    exit /b 1
)

echo   PHP found: !PHP_EXE!
"!PHP_EXE!" -v 2>&1 | findstr /R "PHP"
echo.

REM Check PHP version (need >= 8.1)
"!PHP_EXE!" -r "echo version_compare(PHP_VERSION, '8.1', '>=') ? 'OK' : 'OLD';" > phpver.tmp 2>&1
set /p PHP_VER_CHECK=<phpver.tmp
del phpver.tmp >nul 2>&1

if not "!PHP_VER_CHECK!"=="OK" (
    echo   WARNING: PHP version is below 8.1. Laravel 10 needs PHP 8.1+
    echo   Please update PHP in Laragon:
    echo     1. Right-click Laragon tray icon
    echo     2. PHP ^> Version ^> Download newer version
    echo.
    set /p "CONT=Continue anyway? (y/n): "
    if /i not "!CONT!"=="y" exit /b 1
)

REM Add PHP to PATH for this session
set "PATH=!PHP_DIR!;!PATH!"

REM Enable extensions in php.ini if needed
set "PHP_INI=!PHP_DIR!\php.ini"
if not exist "!PHP_INI!" (
    if exist "!PHP_DIR!\php.ini-development" (
        copy "!PHP_DIR!\php.ini-development" "!PHP_INI!" >nul
        echo   Created php.ini from development template.
    )
)

if exist "!PHP_INI!" (
    echo   Enabling required PHP extensions...
    for %%e in (mbstring openssl pdo_mysql gd curl zip fileinfo bcmath intl xml ctype) do (
        findstr /C:";extension=%%e" "!PHP_INI!" >nul 2>&1
        if !ERRORLEVEL!==0 (
            powershell -Command "(Get-Content '!PHP_INI!') -replace ';extension=%%e', 'extension=%%e' | Set-Content '!PHP_INI!'"
            echo     [ENABLED] %%e
        )
    )
    REM Enable extension_dir
    findstr /C:";extension_dir" "!PHP_INI!" >nul 2>&1
    if !ERRORLEVEL!==0 (
        powershell -Command "(Get-Content '!PHP_INI!') -replace ';extension_dir = \"ext\"', 'extension_dir = \"ext\"' | Set-Content '!PHP_INI!'"
        echo     [ENABLED] extension_dir
    )
)

REM ---- Step 3: Find or Install Composer ----
echo.
echo [3/7] Checking Composer...

set "COMPOSER_CMD="

REM Check if composer is in Laragon
if exist "!LARAGON_DIR!\bin\composer\composer.phar" (
    set "COMPOSER_CMD="!PHP_EXE!" "!LARAGON_DIR!\bin\composer\composer.phar""
    echo   Composer found in Laragon: !LARAGON_DIR!\bin\composer\
    goto :composer_found
)

REM Check if composer is in Laragon usr\bin
if exist "!LARAGON_DIR!\usr\bin\composer.phar" (
    set "COMPOSER_CMD="!PHP_EXE!" "!LARAGON_DIR!\usr\bin\composer.phar""
    echo   Composer found in Laragon: !LARAGON_DIR!\usr\bin\
    goto :composer_found
)

REM Check system PATH
where composer >nul 2>&1
if %ERRORLEVEL%==0 (
    set "COMPOSER_CMD=composer"
    echo   Composer found in system PATH.
    goto :composer_found
)

REM Check local composer.phar
if exist "composer.phar" (
    set "COMPOSER_CMD="!PHP_EXE!" composer.phar"
    echo   composer.phar found in project directory.
    goto :composer_found
)

REM Download Composer
echo   Composer NOT found. Downloading...
powershell -Command "try { [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; $ProgressPreference = 'SilentlyContinue'; Invoke-WebRequest -Uri 'https://getcomposer.org/installer' -OutFile 'composer-setup.php' -UseBasicParsing } catch { Write-Host $_.Exception.Message }"

if exist "composer-setup.php" (
    echo   Running Composer installer...
    "!PHP_EXE!" composer-setup.php --quiet 2>nul
    del composer-setup.php >nul 2>&1
    
    if exist "composer.phar" (
        set "COMPOSER_CMD="!PHP_EXE!" composer.phar"
        echo   Composer downloaded as composer.phar
        
        REM Try to install in Laragon bin
        if not exist "!LARAGON_DIR!\bin\composer" mkdir "!LARAGON_DIR!\bin\composer"
        copy composer.phar "!LARAGON_DIR!\bin\composer\composer.phar" >nul 2>&1
        echo   Also copied to Laragon bin for future use.
    ) else (
        echo   ERROR: Failed to download Composer.
        pause
        exit /b 1
    )
) else (
    echo   ERROR: Could not download Composer installer.
    echo   Please install manually: https://getcomposer.org/download/
    pause
    exit /b 1
)

:composer_found
echo   Composer: !COMPOSER_CMD!
echo.

REM ---- Step 4: Run Composer Install ----
echo [4/7] Running composer install...
!COMPOSER_CMD! install --no-interaction --prefer-dist
if %ERRORLEVEL% neq 0 (
    echo.
    echo   ERROR: composer install failed.
    echo   Try running: !COMPOSER_CMD! install
    pause
    exit /b 1
)
echo   Dependencies installed successfully.
echo.

REM ---- Step 5: Configure Environment ----
echo [5/7] Configuring environment...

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

echo   Generating application key...
if exist "artisan" (
    "!PHP_EXE!" artisan key:generate --force 2>&1
) else (
    echo   WARNING: artisan not found.
)

REM Create storage directories
if not exist "storage\app\public" mkdir "storage\app\public"
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\logs" mkdir "storage\logs"
if not exist "bootstrap\cache" mkdir "bootstrap\cache"
if not exist "public\uploads\products" mkdir "public\uploads\products"
if not exist "public\uploads\projects" mkdir "public\uploads\projects"
if not exist "public\uploads\settings" mkdir "public\uploads\settings"
echo.

REM ---- Step 6: Database Migration ----
echo [6/7] Database setup...
echo.
echo   IMPORTANT: Make sure MySQL is started in Laragon!
echo   (Right-click Laragon tray icon ^> Start MySQL)
echo.
echo   Your .env database settings:
findstr /C:"DB_DATABASE" .env 2>nul
findstr /C:"DB_USERNAME" .env 2>nul
findstr /C:"DB_PASSWORD" .env 2>nul
echo.
echo   Press any key to run migrations, or Ctrl+C to abort...
pause >nul

"!PHP_EXE!" artisan config:clear 2>nul
"!PHP_EXE!" artisan cache:clear 2>nul

echo   Running migrations...
"!PHP_EXE!" artisan migrate --force 2>&1
if %ERRORLEVEL% neq 0 (
    echo.
    echo   WARNING: Migration failed.
    echo   Possible causes:
    echo     1. MySQL not started - Start it from Laragon
    echo     2. Database doesn't exist - Create it first:
    echo        "!PHP_EXE!" artisan db:create or use phpMyAdmin
    echo     3. Wrong credentials in .env
    echo.
    echo   You can retry later: php artisan migrate
) else (
    echo   Migrations completed!
    echo   Seeding database...
    "!PHP_EXE!" artisan db:seed --force 2>&1
    if %ERRORLEVEL% neq 0 (
        echo   WARNING: Seeding failed. Run later: php artisan db:seed
    ) else (
        echo   Database seeded successfully!
    )
)

"!PHP_EXE!" artisan storage:link 2>nul
echo.

REM ---- Step 7: Done ----
echo [7/7] Setup Complete!
echo.
echo ============================================================
echo   SETUP FINISHED SUCCESSFULLY!
echo ============================================================
echo.
echo   To start the server, run:
     laragon-serve.bat
   Or:
     php artisan serve
.
echo.
echo   Then open: http://localhost:8000
echo.
echo   Or use Laragon's built-in:
     Right-click Laragon ^> Start All
     Then visit: http://localhost/civilBD/public
.
echo.
echo   Default logins:
echo     Admin:    admin@buildhome.com / password
echo     Staff:    engineer@buildhome.com / password
echo.
echo ============================================================
echo   Press any key to start the server now...
pause >nul

"!PHP_EXE!" artisan serve
pause
