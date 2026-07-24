<?php
/**
 * config.php
 * Centralized application configuration.
 *
 * This file is the single source of truth for database connection
 * settings. All other PHP files must include this file instead of
 * hardcoding credentials. Values are read from environment variables
 * so the same codebase runs unchanged in local dev (docker-compose),
 * CI (Jenkins), and production (Kubernetes) — only the environment
 * differs, not the code.
 */

// Fall back to local XAMPP-style defaults only if no env var is set,
// so the app still works for anyone running it the old way.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'id');

/**
 * Returns a shared mysqli connection.
 * Centralizing this also means we only have ONE place that can leak
 * a connection error message, instead of eight copy-pasted ones.
 */
function get_db_connection(): mysqli {
    static $conn = null;

    if ($conn === null) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, (int) DB_PORT);
        if (!$conn) {
            error_log('DB connection failed: ' . mysqli_connect_error());
            die('Service temporarily unavailable. Please try again later.');
        }
    }

    return $conn;
}
