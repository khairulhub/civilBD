@echo off
REM ============================================================
REM  BuildHome BD - Laragon Quick Setup (Windows)
REM  Works in CMD, PowerShell, AND Cmder (Laragon Terminal)
REM
REM  Run: laragon-setup.bat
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
    pause
    exit /b 1
)

echo   Laragon found: !LARAGON_DIR!
echo.

REM ---- Step 2: Find PHP in Laragon ----
echo [2/8] Finding PHP in Laragon...

set "PHP_DIR="
set "PHP_EXE="

REM Use PowerShell to find PHP (works in CMD, Cmder, and PowerShell)
REM This avoids the 'sort /r' issue with Cmder's Unix sort command
if exist "!LARAGON_DIR!\bin\php" (
    for /f "tokens=*" %%v in ('powershell -NoProfile -Command "Get-ChildItem -Path '!LARAGON_DIR!\bin\php' -Directory | Sort-Object Name -Descending | Select-Object -First 1 -ExpandProperty Name" 2^>nul') do (
        if "!PHP_DIR!"=="" (
            if exist "!LARAGON_DIR!\bin\php\%%v\php.exe" (
                set "PHP_DIR=!LARAGON_DIR!\bin\php\%%v"
                set "PHP_EXE=!LARAGON_DIR!\bin\php\%%v\php.exe"
            )
        )
    )
)

REM Fallback: try dir /b /ad /o-n (Windows native sort, no external sort command)
if "!PHP_EXE!"=="" (
    if exist "!LARAGON_DIR!\bin\php" (
        for /f "tokens=*" %%v in ('dir /b /ad /o-n "!LARAGON_DIR!\bin\php" 2^>nul') do (
            if "!PHP_DIR!"=="" (
                if exist "!LARAGON_DIR!\bin\php\%%v\php.exe" (
                    set "PHP_DIR=!LARAGON_DIR!\bin\php\%%v"
                    set "PHP_EXE=!LARAGON_DIR!\bin\php\%%v\php.exe"
                )
            )
        )
    )
)

REM Check usr\bin (some Laragon versions)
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
            powershell -NoProfile -Command "(Get-Content '!PHP_INI!') -replace ';extension=%%e', 'extension=%%e' | Set-Content '!PHP_INI!'"
            echo     [ENABLED] %%e
        )
    )
    findstr /C:";extension_dir" "!PHP_INI!" >nul 2>&1
    if !ERRORLEVEL!==0 (
        powershell -NoProfile -Command "(Get-Content '!PHP_INI!') -replace ';extension_dir = \"ext\"', 'extension_dir = \"ext\"' | Set-Content '!PHP_INI!'"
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
powershell -NoProfile -Command "try { [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; $ProgressPreference = 'SilentlyContinue'; Invoke-WebRequest -Uri 'https://getcomposer.org/installer' -OutFile 'composer-setup.php' -UseBasicParsing } catch { Write-Host $_.Exception.Message }"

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

!COMPOSER_CMD! config policy.advisories.block false 2>nul
if %ERRORLEVEL% neq 0 (
    echo   [INFO] Setting policy via composer.json directly...
    powershell -NoProfile -Command "$json = Get-Content 'composer.json' -Raw | ConvertFrom-Json; if (-not $json.PSObject.Properties.Name -contains 'policy') { $policy = @{advisories=@{block=$false}}; $json | Add-Member -NotePropertyName 'policy' -NotePropertyValue $policy -Force; $json | ConvertTo-Json -Depth 10 | Set-Content 'composer.json' }"
)

echo   Done.
echo.

REM ---- Step 5: Run Composer Install ----
echo [5/8] Running composer install...
!COMPOSER_CMD! install --no-interaction --prefer-dist 2>&1

if %ERRORLEVEL% neq 0 (
    echo.
    echo   Retrying with composer update...
    !COMPOSER_CMD! update --no-interaction --prefer-dist 2>&1
    
    if %ERRORLEVEL% neq 0 (
        echo.
        echo   ERROR: composer install/update failed.
        echo.
        echo   Manual fix - run in this terminal:
        echo     !COMPOSER_CMD! config policy.advisories.block false
        echo     !COMPOSER_CMD! install
        pause
        exit /b 1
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
echo   Your .env database settings:
findstr /C:"DB_DATABASE" .env 2>nul
findstr /C:"DB_USERNAME" .env 2>nul
findstr /C:"DB_PASSWORD" .env 2>nul
echo.
echo   If database doesn't exist, create it at:
echo     http://localhost/phpmyadmin  (database name: buildhome_bd)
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
    echo   Create the database first at http://localhost/phpmyadmin
    echo   Then run: "!PHP_EXE!" artisan migrate
) else (
    echo   Migrations completed!
    echo   Seeding database...
    "!PHP_EXE!" artisan db:seed --force 2>&1
    if %ERRORLEVEL% neq 0 (
        echo   WARNING: Seeding failed.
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
echo   SETUP FINISHED!
echo ============================================================
echo.
echo   Start server: laragon-serve.bat
echo   Or visit: http://localhost/civilBD/public
echo.
echo   Admin:    admin@buildhome.com / password
echo   Staff:    engineer@buildhome.com / password
echo.
echo   Press any key to start dev server...
pause >nul

"!PHP_EXE!" artisan serve
pause
