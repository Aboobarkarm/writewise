# 🔐 Software Requirements Specification (SRS) – User Authentication (Writewise)

## 📄 Document Info
- **Module**: User Authentication
- **Project**: Writewise Blog Platform
- **Version**: 2.0
- **Author**: Abubakar Murtala
- **Last Updated**: 2025-01-27
- **Status**: Enhanced with Security & Technical Improvements

---

## 1. 🎯 Purpose

This document defines the functional and technical requirements for the **User Authentication** system in Writewise. It covers user registration, login, session management, logout processes, and security measures to control access to protected areas such as the dashboard and post management features.

---

## 2. 🖥️ Scope

The authentication system enables users to:

- Register a new account with secure validation
- Log in securely with protection against brute force attacks
- Maintain a secure session across pages with timeout protection
- Log out safely with proper session cleanup
- Reset passwords via email (future enhancement)
- Manage account settings (future enhancement)

Only authenticated users can access the dashboard, create posts, and manage their content.

---

## 3. 👤 User Classes

- **Visitor**: Can browse public blog posts  
- **Registered User**: Can log in, access the dashboard, and manage their posts
- **Administrator**: Can manage all users and content (future enhancement)

---

## 4. ✅ Functional Requirements

### 4.1 Registration
- User submits name, email, password, and password confirmation
- Form fields are validated server-side:
  - Required fields validation
  - Email format validation using `filter_var()`
  - Unique email check against database
  - Password strength validation
  - Password confirmation match
- CSRF token validation on form submission
- Passwords are hashed using `password_hash()` with BCRYPT
- User is redirected to login after successful registration
- Error messages displayed inline for each field

### 4.2 Login
- User submits email and password
- CSRF token validation on form submission
- System checks if email exists in database
- Password is verified using `password_verify()`
- Session is started upon successful login with secure settings
- Session regeneration to prevent session fixation
- Failed login attempts are tracked and limited
- On failure, specific error message is shown
- Remember me functionality (optional)

### 4.3 Session Management
- Session stores user ID, name, email, and login timestamp
- Sessions expire after 30 minutes of inactivity
- Session ID is regenerated on login for security
- Auth-only pages check session before access
- Sessions destroyed on logout with proper cleanup
- Session data stored securely with `session_start()` configuration

### 4.4 Logout
- Destroys session completely on `logout.php`
- Clears all session variables
- Regenerates session ID
- Redirects to homepage with success message
- Prevents session hijacking

### 4.5 Password Reset (Future Enhancement)
- Email-based password reset functionality
- Secure token generation with expiration (1 hour)
- Password change confirmation
- Email validation before reset

### 4.6 Account Management (Future Enhancement)
- User profile viewing and editing
- Password change functionality with current password verification
- Account deletion with confirmation
- Email change with verification

---

## 5. ⚙️ Non-Functional Requirements

### 5.1 Security
- Passwords never stored as plain text
- SQL Injection protected via PDO + prepared statements
- Input sanitization and validation on all forms using `htmlspecialchars()`
- Sessions protected via `session_start()` and security checks
- **CSRF token validation on all forms**
- **Session timeout after 30 minutes of inactivity**
- **Maximum 5 failed login attempts per hour per IP**
- **Password must contain at least 8 characters with mixed case, numbers, and symbols**
- **HTTPS enforcement in production**
- **Secure session configuration (httponly, secure flags)**
- **Account lockout after 5 failed attempts for 15 minutes**

### 5.2 Performance
- Login/registration complete in < 1 second on typical load
- Minimal JavaScript used for best performance
- Database queries optimized with proper indexing
- Session data stored efficiently

### 5.3 Usability
- Clear error messages for all validation failures
- Responsive design for mobile and desktop
- Accessibility compliance (ARIA labels, semantic HTML)
- Intuitive user interface with proper feedback

---

## 6. 🧪 Validation Rules

| Field           | Rules                                    | Error Messages                    |
|-----------------|------------------------------------------|-----------------------------------|
| Name            | Required, 2–100 characters, alphanumeric | "Name is required", "Invalid name"|
| Email           | Required, valid format, unique           | "Email is required", "Invalid email", "Email already exists" |
| Password        | Required, min 8 chars, mixed case+numbers| "Password too weak", "Password required" |
| Confirm Password| Required, must match password            | "Passwords don't match"           |

### 6.1 Password Strength Requirements
- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter  
- At least one number
- At least one special character (!@#$%^&*)

---

## 7. 🗃️ Database Schema (Users Table)

| Column      | Type         | Description                    | Constraints                    |
|-------------|--------------|--------------------------------|--------------------------------|
| id          | INT          | Auto-increment ID              | PRIMARY KEY, AUTO_INCREMENT    |
| name        | VARCHAR(100) | User's full name               | NOT NULL, UNIQUE              |
| email       | VARCHAR(255) | Unique user email              | NOT NULL, UNIQUE, INDEX       |
| password    | VARCHAR(255) | Hashed password                | NOT NULL                      |
| login_attempts| INT        | Failed login attempts          | DEFAULT 0                     |
| locked_until| TIMESTAMP    | Account lockout until          | NULL                          |
| created_at  | TIMESTAMP    | Account creation timestamp     | DEFAULT CURRENT_TIMESTAMP     |
| updated_at  | TIMESTAMP    | Last update timestamp          | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP |

### 7.1 Database Indexes
- `email` - For fast login lookups
- `name` - For user search functionality

---

## 8. 🛠️ File Structure

```
writewise/
├── auth/
│   ├── register.php          # User registration form & processing
│   ├── login.php             # User login form & processing  
│   ├── logout.php            # Session destruction
│   ├── auth_functions.php    # Shared authentication functions
│   └── session_check.php     # Session validation middleware
├── includes/
│   ├── db.php                # Database connection
│   ├── config.php            # Application configuration
│   └── functions.php         # General utility functions
├── assets/
│   ├── css/
│   └── js/
└── uploads/                  # User uploaded files
```

### 8.1 File Responsibilities

#### `auth/register.php`
- Display registration form with CSRF token
- Process form submission
- Validate user input
- Hash password and store user data
- Handle errors and success messages

#### `auth/login.php`
- Display login form with CSRF token
- Process login credentials
- Verify password and start session
- Track failed login attempts
- Handle account lockouts

#### `auth/logout.php`
- Destroy session completely
- Clear all session variables
- Regenerate session ID
- Redirect to homepage

#### `auth/auth_functions.php`
- `validateRegistration($data)` - Registration validation
- `validateLogin($email, $password)` - Login validation
- `hashPassword($password)` - Password hashing
- `verifyPassword($password, $hash)` - Password verification
- `generateCSRFToken()` - CSRF token generation
- `validateCSRFToken($token)` - CSRF token validation
- `checkLoginAttempts($email)` - Login attempt tracking
- `lockAccount($email)` - Account lockout

#### `auth/session_check.php`
- `requireAuth()` - Require authentication for pages
- `isLoggedIn()` - Check if user is logged in
- `getCurrentUser()` - Get current user data
- `checkSessionTimeout()` - Session timeout validation

---

## 9. 🔒 Security Implementation Details

### 9.1 Session Security
```php
// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // In production
ini_set('session.use_strict_mode', 1);
session_start();
```

### 9.2 CSRF Protection
```php
// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
```

### 9.3 Password Hashing
```php
// Hash password with BCRYPT
$hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
```

### 9.4 Input Sanitization
```php
// Sanitize user input
$cleanInput = htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
```

---

## 10. 🧪 Testing Requirements

### 10.1 Unit Tests
- Registration validation tests
- Login validation tests
- Password strength tests
- CSRF token validation tests

### 10.2 Integration Tests
- Complete registration flow
- Complete login/logout flow
- Session management tests
- Database interaction tests

### 10.3 Security Tests
- SQL injection attempts
- XSS attack attempts
- CSRF attack attempts
- Brute force attack simulation

---

## 11. 📊 Error Handling

### 11.1 Error Types
- **Validation Errors**: Form field validation failures
- **Authentication Errors**: Login/registration failures
- **Security Errors**: CSRF, session, or permission violations
- **System Errors**: Database or server errors

### 11.2 Error Response Format
```php
$error = [
    'type' => 'validation|auth|security|system',
    'message' => 'User-friendly error message',
    'field' => 'field_name', // For validation errors
    'code' => 'ERROR_CODE'
];
```

---

## 12. 📈 Future Enhancements

### 12.1 Phase 2 Features
- Email verification on registration
- Password reset functionality
- Remember me functionality
- Two-factor authentication (2FA)
- Social media login integration

### 12.2 Phase 3 Features
- User roles and permissions
- Admin panel for user management
- Account activity logging
- Advanced security features (IP blocking, device tracking)

---

## 13. 📋 Implementation Checklist

- [ ] Database schema creation and alignment
- [ ] Registration form and processing
- [ ] Login form and processing
- [ ] Logout functionality
- [ ] Session management
- [ ] CSRF protection
- [ ] Password strength validation
- [ ] Login attempt tracking
- [ ] Account lockout mechanism
- [ ] Error handling and messages
- [ ] Security testing
- [ ] Documentation updates

---

*This document serves as the complete specification for implementing a secure, robust user authentication system for the Writewise blog platform.*

