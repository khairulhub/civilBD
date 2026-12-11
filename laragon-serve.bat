@echo off
REM ============================================================
REM  BuildHome BD - Start Server via Laragon PHP
REM  Uses Laragon's PHP even if not in system PATH
REM ============================================================

title BuildHome BD - Server (Laragon)

echo.
echo ============================================================
echo   BuildHome BD - Starting Server (Laragon)
echo ============================================================
echo.

REM Detect Laragon
set "LARAGON_DIR="
for %%L in ("C:\laragon" "D:\laragon") do (
    if exist %%~L\bin set "LARAGON_DIR=%%~L"
)

if "!LARAGON_DIR!"=="" (
    set /p "LARAGON_DIR=Enter Laragon path (e.g. C:\laragon): "
)

REM Find PHP
set "PHP_EXE="
for /f "tokens=*" %%v in ('dir /b /ad "!LARAGON_DIR!\bin\php" 2^>nul ^| sort /r') do (
    if "!PHP_EXE!"=="" if exist "!LARAGON_DIR!\bin\php\%%v\php.exe" set "PHP_EXE=!LARAGON_DIR!\bin\php\%%v\php.exe"
)

if "!PHP_EXE!"=="" (
    echo ERROR: PHP not found in Laragon.
    pause
    exit /b 1
)

echo Using PHP: !PHP_EXE!
"!PHP_EXE!" -v
echo.

REM Clear caches
echo Clearing caches...
"!PHP_EXE!" artisan config:clear 2>nul
"!PHP_EXE!" artisan cache:clear 2>nul
"!PHP_EXE!" artisan view:clear 2>nul

REM Start server
echo.
echo Starting server on http://localhost:8000
echo Press Ctrl+C to stop.
echo.

"!PHP_EXE!" artisan serve --host=localhost --port=8000
pause
