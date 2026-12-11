#!/usr/bin/env bash
# ============================================================
#  BuildHome BD - Start Development Server (Linux/macOS)
#  Run: chmod +x start-server.sh && ./start-server.sh
# ============================================================

echo ""
echo "============================================================"
echo "  BuildHome BD - Starting Server"
echo "============================================================"
echo ""

# Check PHP
if ! command -v php &>/dev/null; then
    echo -e "\033[0;31m[ERROR]\033[0m PHP is not installed."
    echo "Run setup.sh first."
    exit 1
fi

# Check artisan
if [ ! -f "artisan" ]; then
    echo -e "\033[0;31m[ERROR]\033[0m artisan file not found."
    echo "Make sure you are in the project root directory."
    exit 1
fi

# Clear caches
echo "[*] Clearing caches..."
php artisan config:clear 2>/dev/null || true
php artisan cache:clear 2>/dev/null || true
php artisan view:clear 2>/dev/null || true

# Start server
PORT=${1:-8000}
echo ""
echo "[*] Starting development server on http://localhost:${PORT}"
echo "[*] Press Ctrl+C to stop."
echo ""

php artisan serve --host=localhost --port=${PORT}
