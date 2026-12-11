@echo off
REM ============================================================
REM  BuildHome BD - Start Development Server (Windows)
REM  Run: start-server.bat
REM ============================================================

title BuildHome BD - Development Server

echo.
echo ============================================================
echo   BuildHome BD - Starting Server
echo ============================================================
echo.

REM Check if PHP is available
where php >nul 2>&1
if %ERRORLEVEL% neq 0 (
    REM Try local PHP directory
    if exist "%CD%\php\php.exe" (
        set "PATH=%CD%\php;%PATH%"
    ) else (
        echo ERROR: PHP is not installed or not in PATH.
        echo Run setup.bat first to install PHP.
        pause
        exit /b 1
    )
)

REM Check if artisan exists
if not exist "artisan" (
    echo ERROR: artisan file not found.
    echo Make sure you are in the project root directory.
    pause
    exit /b 1
)

REM Clear caches
echo Clearing caches...
php artisan config:clear 2>nul
php artisan cache:clear 2>nul
php artisan view:clear 2>nul

REM Start server
echo.
echo Starting development server on http://localhost:8000
echo Press Ctrl+C to stop the server.
echo.

php artisan serve --host=localhost --port=8000

pause
