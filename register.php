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
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? ''
        ];
        
        // Validate registration data
        $errors = validateRegistration($formData);
        
        // If no errors, register the user
        if (empty($errors)) {
            $result = registerUser($formData);
            
            if ($result['success']) {
                // Redirect to login with success message
                header('Location: login.php?message=registration_success');
                exit();
            } else {
                $errors['general'] = $result['error'];
            }
        }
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
  <title>Register - Writewise</title>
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

    .register-container {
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

    input[type="text"],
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

    .field-error {
      color: #ff4444;
      font-size: 0.8rem;
      margin-top: -0.5rem;
      margin-bottom: 0.5rem;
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
  <div class="register-container">
    <h2>Create Your Account</h2>
    
    <?php if (isset($errors['general'])): ?>
      <div class="error-message"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
      
      <label for="name">Name</label>
      <input 
        type="text" 
        id="name" 
        name="name" 
        placeholder="Enter your name" 
        value="<?php echo htmlspecialchars($formData['name'] ?? ''); ?>"
      />
      <?php if (isset($errors['name'])): ?>
        <div class="field-error"><?php echo htmlspecialchars($errors['name']); ?></div>
      <?php endif; ?>

      <label for="email">Email</label>
      <input 
        type="email" 
        id="email" 
        name="email" 
        placeholder="Enter your email" 
        value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
      />
      <?php if (isset($errors['email'])): ?>
        <div class="field-error"><?php echo htmlspecialchars($errors['email']); ?></div>
      <?php endif; ?>

      <label for="password">Password</label>
      <input 
        type="password" 
        id="password" 
        name="password" 
        placeholder="Create a password (min 6 chars)" 
      />
      <?php if (isset($errors['password'])): ?>
        <div class="field-error"><?php echo htmlspecialchars($errors['password']); ?></div>
      <?php endif; ?>

      <label for="confirm_password">Confirm Password</label>
      <input 
        type="password" 
        id="confirm_password" 
        name="confirm_password" 
        placeholder="Confirm your password" 
      />
      <?php if (isset($errors['confirm_password'])): ?>
        <div class="field-error"><?php echo htmlspecialchars($errors['confirm_password']); ?></div>
      <?php endif; ?>

      <button type="submit">Register</button>
    </form>
    <div class="link">
      <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
  </div>
</body>
</html>
