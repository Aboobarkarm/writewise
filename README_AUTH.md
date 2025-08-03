# 🔐 Writewise Authentication System

## 📋 Overview

This document describes the complete authentication system implemented for the Writewise blog platform. The system provides secure user registration, login, session management, and logout functionality with comprehensive security features.

## 🚀 Features Implemented

### ✅ Core Authentication
- **User Registration**: Secure account creation with validation
- **User Login**: Protected login with brute force protection
- **Session Management**: Secure session handling with timeout
- **Logout**: Complete session destruction

### ✅ Security Features
- **CSRF Protection**: All forms protected against CSRF attacks
- **Password Hashing**: BCRYPT hashing with cost factor 12
- **Input Sanitization**: All user inputs sanitized and validated
- **SQL Injection Protection**: PDO prepared statements
- **Account Lockout**: 5 failed attempts lock account for 15 minutes
- **Session Security**: HttpOnly cookies, secure session configuration
- **Password Strength**: Enforced strong password requirements

### ✅ User Experience
- **Form Validation**: Real-time validation with clear error messages
- **Responsive Design**: Mobile-friendly authentication forms
- **Accessibility**: ARIA labels and semantic HTML
- **Error Handling**: User-friendly error messages

## 📁 File Structure

```
writewise/
├── auth_functions.php      # Core authentication functions
├── session_check.php       # Session validation middleware
├── config.php             # Application configuration
├── db.php                 # Database connection
├── register.php           # User registration form
├── login.php              # User login form
├── logout.php             # Session destruction
├── dashboard.php          # Protected dashboard (updated)
├── navbar.php             # Navigation (updated)
└── README_AUTH.md         # This documentation
```

## 🛠️ Installation & Setup

### 1. Database Setup
The system automatically creates the required database tables when `db.php` is first accessed:

```sql
-- Users table (auto-created)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    login_attempts INT DEFAULT 0,
    locked_until TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_name (name)
);
```

### 2. Configuration
Update `config.php` with your database credentials and application settings:

```php
// Database configuration
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'writewise');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application URL (update for production)
define('APP_URL', 'http://localhost/writewise');
```

### 3. File Permissions
Ensure the `uploads/` directory is writable:
```bash
chmod 755 uploads/
```

## 🔧 Usage

### Protecting Pages
To protect a page, include the session check at the top:

```php
<?php
require_once 'session_check.php';
// Your page content here
?>
```

### Checking Authentication Status
```php
<?php
require_once 'auth_functions.php';

if (isLoggedIn()) {
    $user = getCurrentUser();
    echo "Welcome, " . $user['name'];
} else {
    echo "Please log in";
}
?>
```

### User Registration Flow
1. User visits `/register.php`
2. Fills out form with name, email, password, and confirmation
3. System validates all inputs and checks for existing email
4. Password is hashed and user is created in database
5. User is redirected to login page with success message

### User Login Flow
1. User visits `/login.php`
2. Enters email and password
3. System checks login attempts and account lockout status
4. Credentials are verified against database
5. Session is created and user is redirected to dashboard

### Logout Flow
1. User clicks logout link or visits `/logout.php`
2. Session is completely destroyed
3. User is redirected to homepage with success message

## 🔒 Security Features Explained

### CSRF Protection
- Each form includes a unique CSRF token
- Tokens are validated on form submission
- Prevents cross-site request forgery attacks

### Password Security
- Minimum 8 characters
- Must contain uppercase, lowercase, number, and special character
- BCRYPT hashing with cost factor 12
- Secure password verification

### Session Security
- HttpOnly cookies prevent XSS attacks
- Secure cookies in HTTPS environments
- Session timeout after 30 minutes of inactivity
- Session ID regeneration on login

### Account Protection
- Tracks failed login attempts
- Locks account after 5 failed attempts
- 15-minute lockout period
- Automatic reset on successful login

## 📊 Validation Rules

| Field | Requirements | Error Messages |
|-------|-------------|----------------|
| Name | 2-100 chars, alphanumeric | "Name is required", "Invalid name" |
| Email | Valid format, unique | "Email required", "Invalid email", "Email exists" |
| Password | 8+ chars, mixed case+numbers+symbols | "Password too weak" |
| Confirm | Must match password | "Passwords don't match" |

## 🧪 Testing

### Manual Testing Checklist
- [ ] User registration with valid data
- [ ] User registration with invalid data (test all validations)
- [ ] User login with correct credentials
- [ ] User login with incorrect credentials (test lockout)
- [ ] Session timeout after 30 minutes
- [ ] Logout functionality
- [ ] CSRF token validation
- [ ] Password strength requirements
- [ ] Email uniqueness validation

### Security Testing
- [ ] SQL injection attempts
- [ ] XSS attack attempts
- [ ] CSRF attack attempts
- [ ] Brute force attack simulation

## 🚨 Error Handling

The system provides clear error messages for:
- **Validation Errors**: Form field validation failures
- **Authentication Errors**: Login/registration failures
- **Security Errors**: CSRF, session, or permission violations
- **System Errors**: Database or server errors

## 🔄 Future Enhancements

### Phase 2 Features
- Email verification on registration
- Password reset functionality
- Remember me functionality
- Two-factor authentication (2FA)

### Phase 3 Features
- User roles and permissions
- Admin panel for user management
- Account activity logging
- Advanced security features

## 📝 API Reference

### Core Functions

#### `startSecureSession()`
Initializes secure session with proper configuration.

#### `generateCSRFToken()`
Generates a unique CSRF token for form protection.

#### `validateCSRFToken($token)`
Validates a CSRF token against the session.

#### `validateRegistration($data)`
Validates registration form data and returns errors.

#### `registerUser($data)`
Registers a new user in the database.

#### `validateLogin($email, $password)`
Validates login credentials and handles lockouts.

#### `startUserSession($user)`
Creates a secure session for authenticated user.

#### `isLoggedIn()`
Checks if user is currently logged in.

#### `getCurrentUser()`
Returns current user data from session.

#### `requireAuth()`
Requires authentication for protected pages.

#### `logoutUser()`
Destroys session and redirects to homepage.

## 🐛 Troubleshooting

### Common Issues

**Database Connection Error**
- Check database credentials in `config.php`
- Ensure MySQL service is running
- Verify database exists

**Session Issues**
- Check PHP session configuration
- Ensure cookies are enabled
- Verify file permissions

**CSRF Token Errors**
- Check if session is started properly
- Verify token generation and validation
- Ensure forms include hidden CSRF field

### Debug Mode
Enable debug mode in `config.php`:
```php
define('DISPLAY_ERRORS', true);
```

## 📞 Support

For issues or questions about the authentication system:
1. Check this documentation
2. Review error logs
3. Test with debug mode enabled
4. Verify all requirements are met

---

*This authentication system provides enterprise-level security for the Writewise blog platform while maintaining excellent user experience.* 