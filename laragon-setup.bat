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
REM    4. Disables Composer security advisory blocking (for Laravel 10)
REM    5. Runs composer install
REM    6. Configures .env
REM    7. Runs migrations & seed
REM    8. Starts the server
REM ============================================================

setlocal enabledelayedexpansion
title BuildHome BD - Laragon Setup

echo.
echo ============================================================
echo   BuildHome BD - Laragon Quick Setup
echo ============================================================
echo.

REM ---- Step 1: Detect Laragon ----
echo [1/8] Detecting Laragon installation...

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

if "!LARAGON_FOUND!"=="0" (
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
echo [2/8] Finding PHP in Laragon...

set "PHP_DIR="
set "PHP_EXE="

if exist "!LARAGON_DIR!\bin\php" (
    for /f "tokens=*" %%v in ('dir /b /ad "!LARAGON_DIR!\bin\php" 2^>nul ^| sort /r') do (
        if "!PHP_DIR!"=="" (
            if exist "!LARAGON_DIR!\bin\php\%%v\php.exe" (
                set "PHP_DIR=!LARAGON_DIR!\bin\php\%%v"
                set "PHP_EXE=!LARAGON_DIR!\bin\php\%%v\php.exe"
            )
        )
    )
)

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
    pause
    exit /b 1
)

echo   PHP found: !PHP_EXE!
"!PHP_EXE!" -v 2>&1 | findstr /R "PHP"
echo.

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
    findstr /C:";extension_dir" "!PHP_INI!" >nul 2>&1
    if !ERRORLEVEL!==0 (
        powershell -Command "(Get-Content '!PHP_INI!') -replace ';extension_dir = \"ext\"', 'extension_dir = \"ext\"' | Set-Content '!PHP_INI!'"
        echo     [ENABLED] extension_dir
    )
)

REM ---- Step 3: Find or Install Composer ----
echo.
echo [3/8] Checking Composer...

set "COMPOSER_CMD="

if exist "!LARAGON_DIR!\bin\composer\composer.phar" (
    set "COMPOSER_CMD="!PHP_EXE!" "!LARAGON_DIR!\bin\composer\composer.phar""
    echo   Composer found in Laragon: !LARAGON_DIR!\bin\composer\
    goto :composer_found
)

if exist "!LARAGON_DIR!\usr\bin\composer.phar" (
    set "COMPOSER_CMD="!PHP_EXE!" "!LARAGON_DIR!\usr\bin\composer.phar""
    echo   Composer found in Laragon: !LARAGON_DIR!\usr\bin\
    goto :composer_found
)

where composer >nul 2>&1
if %ERRORLEVEL%==0 (
    set "COMPOSER_CMD=composer"
    echo   Composer found in system PATH.
    goto :composer_found
)

if exist "composer.phar" (
    set "COMPOSER_CMD="!PHP_EXE!" composer.phar"
    echo   composer.phar found in project directory.
    goto :composer_found
)

echo   Composer NOT found. Downloading...
powershell -Command "try { [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; $ProgressPreference = 'SilentlyContinue'; Invoke-WebRequest -Uri 'https://getcomposer.org/installer' -OutFile 'composer-setup.php' -UseBasicParsing } catch { Write-Host $_.Exception.Message }"

if exist "composer-setup.php" (
    echo   Running Composer installer...
    "!PHP_EXE!" composer-setup.php --quiet 2>nul
    del composer-setup.php >nul 2>&1
    
    if exist "composer.phar" (
        set "COMPOSER_CMD="!PHP_EXE!" composer.phar"
        echo   Composer downloaded as composer.phar
        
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
    pause
    exit /b 1
)

:composer_found
echo   Composer: !COMPOSER_CMD!
echo.

REM ---- Step 4: Disable Security Advisory Blocking ----
echo [4/8] Configuring Composer (disabling security advisory blocking)...
echo   Composer 2.7+ blocks Laravel 10 packages due to security advisories.
echo   Disabling this to allow Laravel 10 installation...

REM Try setting via composer config command
!COMPOSER_CMD! config policy.advisories.block false 2>nul
if %ERRORLEVEL% neq 0 (
    echo   [INFO] Could not set via composer config, using composer.json directly.
)

REM Also set environment variable as backup
set "COMPOSER_POLICY_ADVISORIES_BLOCK=0"

REM Verify composer.json has the policy setting
findstr /C:"policy" composer.json >nul 2>&1
if %ERRORLEVEL% neq 0 (
    echo   Adding policy to composer.json manually...
    powershell -Command "$json = Get-Content 'composer.json' -Raw | ConvertFrom-Json; $policy = @{advisories=@{block=$false}}; $json | Add-Member -NotePropertyName 'policy' -NotePropertyValue $policy -Force; $json | ConvertTo-Json -Depth 10 | Set-Content 'composer.json'"
)

echo   Done.
echo.

REM ---- Step 5: Run Composer Install ----
echo [5/8] Running composer install...
!COMPOSER_CMD! install --no-interaction --prefer-dist 2>&1

if %ERRORLEVEL% neq 0 (
    echo.
    echo   First attempt failed. Trying with TTY disabled...
    !COMPOSER_CMD! install --no-interaction --prefer-dist --no-plugins 2>&1
    
    if %ERRORLEVEL% neq 0 (
        echo.
        echo   Trying composer update instead...
        !COMPOSER_CMD! update --no-interaction --prefer-dist 2>&1
        
        if %ERRORLEVEL% neq 0 (
            echo.
            echo   ERROR: All composer install attempts failed.
            echo.
            echo   Manual fix - run these commands in Laragon Terminal:
            echo     1. Right-click Laragon tray icon
            echo     2. Click "Terminal"
            echo     3. cd C:\laragon\www\civilBD
            echo     4. composer config policy.advisories.block false
            echo     5. composer install
            pause
            exit /b 1
        )
    )
)
echo   Dependencies installed successfully.
echo.

REM ---- Step 6: Configure Environment ----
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

REM ---- Step 7: Database Migration ----
echo [7/8] Database setup...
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
    echo     2. Database doesn't exist - Create it in phpMyAdmin:
    echo        Go to http://localhost/phpmyadmin
    echo        Create database named: buildhome_bd
    echo     3. Wrong credentials in .env
    echo.
    echo   You can retry later with Laragon Terminal:
    echo     cd C:\laragon\www\civilBD
    echo     php artisan migrate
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

REM ---- Step 8: Done ----
echo [8/8] Setup Complete!
echo.
echo ============================================================
echo   SETUP FINISHED SUCCESSFULLY!
echo ============================================================
echo.
echo   To start the server:
echo     Option A: Run laragon-serve.bat
echo     Option B: Right-click Laragon tray ^> Start All
echo               Then visit: http://localhost/civilBD/public
echo.
echo   Default logins:
echo     Admin:    admin@buildhome.com / password
echo     Staff:    engineer@buildhome.com / password
echo     Dealer:   dealer@buildhome.com / password
echo.
echo ============================================================
echo   Press any key to start the dev server now...
pause >nul

"!PHP_EXE!" artisan serve
pause
