<?php
/**
 * Configuration file for Writewise
 * Centralized settings for the application
 */

// Database configuration
// These constants define the database connection parameters for the application.
// - DB_HOST: The hostname or IP address of the MySQL server.
// - DB_NAME: The name of the database to use (in this case, 'writewise').
// - DB_USER: The username for connecting to the database (default is 'root' for local development).
// - DB_PASS: The password for the database user (empty string '' for local development, but should be set in production).

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'writewise');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application configuration
define('APP_NAME', 'Writewise');
define('APP_VERSION', '2.0');
define('APP_URL', 'http://localhost/writewise'); // Update for production

// Security configuration
define('SESSION_TIMEOUT', 30 * 60); // 30 minutes in seconds
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 15 * 60); // 15 minutes in seconds
define('PASSWORD_MIN_LENGTH', 6);
define('CSRF_TOKEN_LENGTH', 32);

// File upload configuration
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Error reporting configuration
// DISPLAY_ERRORS controls whether PHP errors are shown (for development) or hidden (for production).
// When true, all errors and startup errors are displayed; when false, errors are hidden for security.
define('DISPLAY_ERRORS', true);

if (DISPLAY_ERRORS) {
    // Show all errors and startup errors (useful for debugging during development)
    // ini_set is a PHP function that sets the value of a configuration option at runtime.
    // Here, 'display_errors' is set to 1 (true), which tells PHP to show errors in the browser.
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    // Hide all errors and startup errors (recommended for production)
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}

// Timezone
// Set the default timezone for all date/time functions in the application to Coordinated Universal Time (UTC).
// This ensures consistent time handling across different server environments and avoids issues with local timezones.
date_default_timezone_set('UTC');

// Session configuration - MUST be set before any session starts
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Lax');
    
    // In production, enable secure cookies
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
}
?> 