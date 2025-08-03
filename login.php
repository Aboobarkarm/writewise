

<?php
// Load configuration first (before any session starts)
require_once 'config.php';
require_once 'auth_functions.php';

$errors = [];
$formData = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors['general'] = 'Security validation failed. Please try again.';
    } else {
        // Get form data
        $formData = [
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? ''
        ];
        
        // Validate login credentials
        $result = validateLogin($formData['email'], $formData['password']);
        
        if ($result['success']) {
            // Start user session
            startUserSession($result['user']);
            
            // Redirect to dashboard
            header('Location: dashboard.php');
            exit();
        } else {
            $errors['general'] = $result['error'];
        }
    }
}

// Check for success messages from registration
$successMessage = '';
if (isset($_GET['message'])) {
    switch ($_GET['message']) {
        case 'registration_success':
            $successMessage = 'Registration successful! Please log in with your credentials.';
            break;
        case 'logged_out':
            $successMessage = 'You have been successfully logged out.';
            break;
        case 'session_expired':
            $errors['general'] = 'Your session has expired. Please log in again.';
            break;
    }
}

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Writewise</title>
  <style>
    body {
      margin: 10px;
      font-family: system-ui, sans-serif;
      background-color: #000;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: #1a1a1a;
      padding: 2rem;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.2);
    }

    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #00bfff;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      margin-bottom: 0.5rem;
      font-weight: bold;
    }

    input[type="email"],
    input[type="password"] {
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: none;
      border-radius: 5px;
      background-color: #111;
      color: #fff;
    }

    button {
      padding: 0.75rem;
      background-color: #00bfff;
      color: #000;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #009acd;
    }

    .link {
      text-align: center;
      margin-top: 1rem;
    }

    .link a {
      color: #00bfff;
      text-decoration: none;
    }

    .link a:hover {
      text-decoration: underline;
    }

    .error-message {
      background-color: #ff4444;
      color: #fff;
      padding: 0.75rem;
      border-radius: 5px;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }

    .success-message {
      background-color: #00ff88;
      color: #000;
      padding: 0.75rem;
      border-radius: 5px;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login to Your Account</h2>
    
    <?php if (isset($errors['general'])): ?>
      <div class="error-message"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>
    
    <?php if (!empty($successMessage)): ?>
      <div class="success-message"><?php echo htmlspecialchars($successMessage); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
      
      <label for="email">Email</label>
      <input 
        type="email" 
        id="email" 
        name="email" 
        placeholder="Enter your email" 
        value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
        aria-label="Email" 
      />

      <label for="password">Password</label>
      <input 
        type="password" 
        id="password" 
        name="password" 
        placeholder="Enter your password" 
        aria-label="Password" 
      />

      <button type="submit">Login</button>
    </form>
    <div class="link">
      <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
  </div>
</body>
</html>
