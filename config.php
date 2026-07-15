<?php
/**
 * config.php
 * -----------------------------------------------------------------
 * Concept Academy ERP  |  Database Configuration
 * -----------------------------------------------------------------
 * Central place for the PDO connection used across the Fee
 * Structure module. Keeping credentials here (and, ideally, pulling
 * them from environment variables in real production use) means the
 * rest of the codebase never touches raw connection details.
 * -----------------------------------------------------------------
 */

declare(strict_types=1);

// ---- Error visibility -----------------------------------------------------
// In production, log errors instead of displaying them to the browser.
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// ---- Database credentials --------------------------------------------------
// Prefer environment variables when available (e.g. set via Apache/Nginx,
// Docker, or a .env loader). Falls back to local defaults for convenience.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'concept_academy');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a shared PDO instance (simple singleton) configured with
 * safe defaults: exceptions on error, real prepared statements
 * (no emulation), and associative fetch mode.
 */
function get_db_connection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // use real prepared statements
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Unable to connect to the database. Please contact the system administrator.',
        ]);
        exit;
    }
}