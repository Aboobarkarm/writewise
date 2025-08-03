<?php
/**
 * Authentication Functions for Writewise
 * Handles user registration, login, validation, and security features
 */

// Load configuration first (before any session starts)
require_once 'config.php';
require_once 'db.php';

// Start secure session
function startSecureSession() {
    // Session configuration is already set in config.php
    // Just start the session if it hasn't been started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

// Sanitize user input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Validate email format
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Check if email exists in database
function emailExists($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}

// Validate password strength
function validatePassword($password) {
    $errors = [];
    
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number";
    }
    
    if (!preg_match('/[!@#$%^&*]/', $password)) {
        $errors[] = "Password must contain at least one special character (!@#$%^&*)";
    }
    
    return $errors;
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Validate registration data
function validateRegistration($data) {
    $errors = [];
    
    // Validate name
    if (empty($data['name'])) {
        $errors['name'] = "Name is required";
    } elseif (strlen($data['name']) < 2 || strlen($data['name']) > 100) {
        $errors['name'] = "Name must be between 2 and 100 characters";
    } elseif (!preg_match('/^[a-zA-Z0-9\s]+$/', $data['name'])) {
        $errors['name'] = "Name can only contain letters, numbers, and spaces";
    }
    
    // Validate email
    if (empty($data['email'])) {
        $errors['email'] = "Email is required";
    } elseif (!validateEmail($data['email'])) {
        $errors['email'] = "Please enter a valid email address";
    } elseif (emailExists($data['email'])) {
        $errors['email'] = "This email is already registered";
    }
    
    // Validate password
    $passwordErrors = validatePassword($data['password']);
    if (!empty($passwordErrors)) {
        $errors['password'] = implode(", ", $passwordErrors);
    }
    
    // Validate password confirmation
    if (empty($data['confirm_password'])) {
        $errors['confirm_password'] = "Please confirm your password";
    } elseif ($data['password'] !== $data['confirm_password']) {
        $errors['confirm_password'] = "Passwords do not match";
    }
    
    return $errors;
}

// Register new user
function registerUser($data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password) 
            VALUES (?, ?, ?)
        ");
        
        $hashedPassword = hashPassword($data['password']);
        
        $stmt->execute([
            sanitizeInput($data['name']),
            sanitizeInput($data['email']),
            $hashedPassword
        ]);
        
        return ['success' => true, 'user_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'error' => 'Registration failed. Please try again.'];
    }
}

// Check login attempts and account lockout
function checkLoginAttempts($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT login_attempts, locked_until 
            FROM users 
            WHERE email = ?
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            return ['locked' => false, 'attempts' => 0];
        }
        
        // Check if account is locked
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
            $lockoutTime = date('H:i:s', strtotime($user['locked_until']));
            return [
                'locked' => true, 
                'message' => "Account is locked until {$lockoutTime}. Please try again later.",
                'attempts' => $user['login_attempts']
            ];
        }
        
        // Reset lockout if expired
        if ($user['locked_until'] && strtotime($user['locked_until']) <= time()) {
            resetLoginAttempts($email);
            return ['locked' => false, 'attempts' => 0];
        }
        
        return ['locked' => false, 'attempts' => $user['login_attempts']];
    } catch (PDOException $e) {
        return ['locked' => false, 'attempts' => 0];
    }
}

// Increment login attempts
function incrementLoginAttempts($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET login_attempts = login_attempts + 1,
                locked_until = CASE 
                    WHEN login_attempts >= 4 THEN DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                    ELSE NULL 
                END
            WHERE email = ?
        ");
        $stmt->execute([$email]);
    } catch (PDOException $e) {
        // Log error silently
    }
}

// Reset login attempts
function resetLoginAttempts($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE users 
            SET login_attempts = 0, locked_until = NULL 
            WHERE email = ?
        ");
        $stmt->execute([$email]);
    } catch (PDOException $e) {
        // Log error silently
    }
}

// Validate login credentials
function validateLogin($email, $password) {
    global $pdo;
    
    // Check login attempts first
    $attemptCheck = checkLoginAttempts($email);
    if ($attemptCheck['locked']) {
        return ['success' => false, 'error' => $attemptCheck['message']];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT id, name, email, password 
            FROM users 
            WHERE email = ?
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            incrementLoginAttempts($email);
            return ['success' => false, 'error' => 'Invalid email or password'];
        }
        
        if (!verifyPassword($password, $user['password'])) {
            incrementLoginAttempts($email);
            return ['success' => false, 'error' => 'Invalid email or password'];
        }
        
        // Reset login attempts on successful login
        resetLoginAttempts($email);
        
        return [
            'success' => true, 
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ];
    } catch (PDOException $e) {
        return ['success' => false, 'error' => 'Login failed. Please try again.'];
    }
}

// Start user session
function startUserSession($user) {
    // Regenerate session ID for security
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Get current user data
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email']
    ];
}

// Check session timeout (30 minutes)
function checkSessionTimeout() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $timeout = 30 * 60; // 30 minutes in seconds
    $lastActivity = $_SESSION['last_activity'] ?? 0;
    
    if (time() - $lastActivity > $timeout) {
        // Session expired
        destroySession();
        return false;
    }
    
    // Update last activity
    $_SESSION['last_activity'] = time();
    return true;
}

// Require authentication for pages
function requireAuth() {
    startSecureSession();
    
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    if (!checkSessionTimeout()) {
        header('Location: login.php?error=session_expired');
        exit();
    }
}

// Destroy session completely
function destroySession() {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
}

// Logout user
function logoutUser() {
    destroySession();
    header('Location: index.php?message=logged_out');
    exit();
}

// Display error message
function displayError($error) {
    if (!empty($error)) {
        return '<div class="error-message">' . htmlspecialchars($error) . '</div>';
    }
    return '';
}

// Display success message
function displaySuccess($message) {
    if (!empty($message)) {
        return '<div class="success-message">' . htmlspecialchars($message) . '</div>';
    }
    return '';
}

// Initialize secure session
startSecureSession();
?> 