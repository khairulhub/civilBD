<?php
/**
 * BuildHome BD - System Requirements Checker
 * Run: php check-system.php
 *
 * This script checks if your system meets all requirements
 * to run the Laravel application.
 */

$requiredPhp = '8.1.0';
$requiredExtensions = [
    'mbstring',
    'openssl',
    'pdo',
    'pdo_mysql',
    'tokenizer',
    'xml',
    'ctype',
    'json',
    'bcmath',
    'fileinfo',
    'gd',
    'curl',
    'zip',
];

$optionalExtensions = [
    'intl',
    'opcache',
    'redis',
    'memcached',
];

echo "\n";
echo "========================================\n";
echo "  BuildHome BD - System Check\n";
echo "========================================\n\n";

// Check PHP version
echo "[*] Checking PHP Version...\n";
$currentPhp = PHP_VERSION;
echo "    Required: >= {$requiredPhp}\n";
echo "    Installed: {$currentPhp}\n";

if (version_compare($currentPhp, $requiredPhp, '>=')) {
    echo "    STATUS: PASS\n\n";
} else {
    echo "    STATUS: FAIL - Please update PHP to {$requiredPhp} or higher\n\n";
    echo "    How to fix:\n";
    echo "      Windows:  Download from https://windows.php.net/download/\n";
    echo "      Linux:    sudo apt-get install php8.1\n";
    echo "      macOS:    brew install php@8.1\n\n";
    if (!isset($argv[1]) || $argv[1] !== '--force') {
        exit(1);
    }
}

// Check extensions
echo "[*] Checking Required PHP Extensions...\n";
$missing = [];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "    [OK]      {$ext}\n";
    } else {
        echo "    [MISSING] {$ext}\n";
        $missing[] = $ext;
    }
}
echo "\n";

if (!empty($missing)) {
    echo "    MISSING EXTENSIONS: " . implode(', ', $missing) . "\n";
    echo "    How to fix:\n";
    echo "      Linux (Ubuntu/Debian):\n";
    echo "        sudo apt-get install -y php8.1-" . implode(" php8.1-", $missing) . "\n";
    echo "        sudo systemctl restart apache2 (or nginx/php-fpm)\n";
    echo "      Windows:\n";
    echo "        Edit php.ini and uncomment: extension=" . implode("\n        extension=", $missing) . "\n";
    echo "      macOS:\n";
    echo "        brew install php@" . explode('.', $requiredPhp)[0] . "\n\n";
    if (!isset($argv[1]) || $argv[1] !== '--force') {
        exit(1);
    }
} else {
    echo "    STATUS: All required extensions loaded.\n\n";
}

// Check optional extensions
echo "[*] Checking Optional Extensions...\n";
foreach ($optionalExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "    [OK]      {$ext}\n";
    } else {
        echo "    [SKIP]    {$ext} (optional)\n";
    }
}
echo "\n";

// Check writable directories
echo "[*] Checking Writable Directories...\n";
$writableDirs = [
    'storage',
    'storage/app',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'bootstrap/cache',
    'public/uploads',
];
$nonWritable = [];
foreach ($writableDirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (!is_dir($path)) {
        @mkdir($path, 0775, true);
    }
    if (is_dir($path) && is_writable($path)) {
        echo "    [OK]      {$dir}\n";
    } else {
        echo "    [FAIL]    {$dir}\n";
        $nonWritable[] = $dir;
    }
}
echo "\n";

if (!empty($nonWritable)) {
    echo "    PERMISSIONS NEEDED:\n";
    echo "      Linux/macOS: chmod -R 775 " . implode(' ', $nonWritable) . "\n";
    echo "                   chown -R www-data:www-data " . implode(' ', $nonWritable) . "\n\n";
}

// Check Composer
echo "[*] Checking Composer...\n";
$composerOutput = [];
exec('composer --version 2>&1', $composerOutput, $composerCode);
if ($composerCode === 0) {
    echo "    [OK] " . $composerOutput[0] . "\n\n";
} else {
    echo "    [MISSING] Composer is not installed.\n";
    echo "    How to fix:\n";
    echo "      Windows:  Download from https://getcomposer.org/Composer-Setup.exe\n";
    echo "      Linux/macOS: curl -sS https://getcomposer.org/installer | php\n";
    echo "                   sudo mv composer.phar /usr/local/bin/composer\n\n";
}

// Check .env file
echo "[*] Checking Environment File...\n";
if (file_exists(__DIR__ . '/.env')) {
    echo "    [OK] .env file exists\n\n";
} else {
    echo "    [INFO] .env file does not exist.\n";
    echo "    Run: cp .env.example .env && php artisan key:generate\n\n";
}

// Summary
echo "========================================\n";
echo "  CHECK COMPLETE\n";
echo "========================================\n";
if (empty($missing) && empty($nonWritable) && $composerCode === 0) {
    echo "  All requirements met! You can now run:\n";
    echo "    composer install\n";
    echo "    php artisan key:generate\n";
    echo "    php artisan migrate --seed\n";
    echo "    php artisan serve\n\n";
    exit(0);
} else {
    echo "  Some issues were found. Please fix them above.\n";
    echo "  Or run setup.bat (Windows) / setup.sh (Linux/macOS)\n";
    echo "  to attempt automatic installation.\n\n";
    exit(1);
}
