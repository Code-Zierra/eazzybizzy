<?php
/**
 * Application Configuration
 * Loads environment variables and provides app-wide settings
 */
namespace App\Config;

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->safeLoad();

// Define constants for easy access
define('APP_NAME', $_ENV['APP_NAME'] ?? 'EazzyBizzy');
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost/eazzybizzy');
define('APP_DEBUG', ($_ENV['APP_DEBUG'] ?? 'false') === 'true');
define('PAYPAL_CLIENT_ID', $_ENV['PAYPAL_CLIENT_ID'] ?? '');
define('PAYPAL_SECRET', $_ENV['PAYPAL_SECRET'] ?? '');
define('PAYPAL_MODE', $_ENV['PAYPAL_MODE'] ?? 'sandbox');
define('CURRENCY', 'USD');
define('CURRENCY_SYMBOL', '$');

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_name($_ENV['SESSION_NAME'] ?? 'EazzyBizzySession');
    session_start();
}

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Timezone
date_default_timezone_set('America/New_York');
