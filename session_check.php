<?php
/**
 * Session Check Middleware for Writewise
 * Include this file at the top of protected pages
 */

// Load configuration first (before any session starts)
require_once 'config.php';
require_once 'auth_functions.php';

// Check if user is authenticated and session is valid
requireAuth();

// Get current user data for use in the page
$currentUser = getCurrentUser();
?> 