<?php
/**
 * Logout functionality for Writewise
 * Destroys session and redirects to homepage
 */

// Load configuration first (before any session starts)
require_once 'config.php';
require_once 'auth_functions.php';

// Destroy session and redirect
logoutUser();
?> 