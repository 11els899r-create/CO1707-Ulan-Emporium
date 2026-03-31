<?php
// ============================================================
//  db.php  –  Single shared database connection (singleton)
//  IMPORTANT: Replace the credentials below with your Vesta
//  server details before uploading.
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ulan_shop');

/**
 * Returns a shared MySQLi connection.
 * Calling getDB() multiple times on the same page reuses one connection.
 */
function getDB(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            // Never expose raw error messages to the browser in production
            error_log('DB connection failed: ' . $conn->connect_error);
            die('<p style="color:red;text-align:center;padding:40px">
                  Database unavailable. Please try again later.</p>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}


