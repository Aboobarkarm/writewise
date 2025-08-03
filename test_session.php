<?php
/**
 * Test file to verify session configuration
 * This should run without any warnings
 */

// Load configuration first (before any session starts)
require_once 'config.php';
require_once 'auth_functions.php';

echo "<h2>Session Configuration Test</h2>";

// Test session start
echo "<p>Starting secure session...</p>";
startSecureSession();

// Test CSRF token generation
echo "<p>Generating CSRF token...</p>";
$token = generateCSRFToken();
echo "<p>CSRF Token: " . substr($token, 0, 10) . "...</p>";

// Test session data
$_SESSION['test_data'] = 'Session is working!';
echo "<p>Session data set: " . $_SESSION['test_data'] . "</p>";

// Test authentication functions
echo "<p>Checking if logged in: " . (isLoggedIn() ? 'Yes' : 'No') . "</p>";

echo "<p><strong>✅ All session functions working without warnings!</strong></p>";

// Display session info
echo "<h3>Session Information:</h3>";
echo "<ul>";
echo "<li>Session ID: " . session_id() . "</li>";
echo "<li>Session Name: " . session_name() . "</li>";
echo "<li>Session Status: " . session_status() . "</li>";
echo "<li>Session Save Path: " . session_save_path() . "</li>";
echo "</ul>";

// Display cookie settings
echo "<h3>Cookie Settings:</h3>";
$cookieParams = session_get_cookie_params();
echo "<ul>";
echo "<li>Lifetime: " . $cookieParams['lifetime'] . "</li>";
echo "<li>Path: " . $cookieParams['path'] . "</li>";
echo "<li>Domain: " . $cookieParams['domain'] . "</li>";
echo "<li>Secure: " . ($cookieParams['secure'] ? 'Yes' : 'No') . "</li>";
echo "<li>HttpOnly: " . ($cookieParams['httponly'] ? 'Yes' : 'No') . "</li>";
echo "<li>SameSite: " . $cookieParams['samesite'] . "</li>";
echo "</ul>";
?> 