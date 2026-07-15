<?php
/**
 * db_config.php
 * -----------------------------------------------------------------
 * Single place to configure the MySQL connection. Included by
 * save_fee.php (and any future fee-related PHP files).
 * Update the 4 constants below to match your hosting/XAMPP setup.
 * -----------------------------------------------------------------
 */

declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'concept_academy';   // your database name
const DB_USER = 'root';              // your MySQL username
const DB_PASS = '';                  // your MySQL password

function get_pdo(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}