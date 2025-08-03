<?php
/**
 * Step 5: Simple Authentication System - PHP vs. MERN Stack
 * Combining all concepts: sessions, forms, database, password hashing
 */

session_start();

// Database connection
$host = '127.0.0.1';
$dbname = 'writewise';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$errors = [];
$success_message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'register') {
        // Registration logic
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validation
        if (empty($name)) $errors[] = "Name is required";
        if (empty($email)) $errors[] = "Email is required";
        if (empty($password)) $errors[] = "Password is required";
        if ($password !== $confirm_password) $errors[] = "Passwords don't match";
        if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
        
        // Check if email already exists
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $errors[] = "Email already registered";
            }
        }
        
        // Register user if no errors
        if (empty($errors)) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password]);
            
            $success_message = "Registration successful! Please log in.";
        }
        
    } elseif ($action === 'login') {
        // Login logic
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validation
        if (empty($email)) $errors[] = "Email is required";
        if (empty($password)) $errors[] = "Password is required";
        
        // Check credentials
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $success_message = "Login successful!";
            } else {
                $errors[] = "Invalid email or password";
            }
        }
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    $success_message = "Logged out successfully!";
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 5: Simple Authentication</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;
        }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; background: #ffe6e6; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .success { color: green; background: #e6ffe6; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .logged-in { background: #e6f3ff; padding: 20px; border-radius: 4px; margin: 20px 0; }
        .tabs { display: flex; margin-bottom: 20px; }
        .tab { padding: 10px 20px; background: #f8f9fa; border: 1px solid #ddd; cursor: pointer; }
        .tab.active { background: #007bff; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .list-disc { list-style-type: disc; padding-left: 1.5rem; }
        .font-mono { font-family: monospace; }
        .text-gray-700 { color: #374151; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Step 5: Simple Authentication System</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <h4>❌ Errors:</h4>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($is_logged_in): ?>
            <div class="logged-in">
                <h2>✅ Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <p>You are logged in with email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                <p>User ID: <?php echo $_SESSION['user_id']; ?></p>
                <a href="?logout=1" style="color: #007bff;">Logout</a>
            </div>
        <?php else: ?>
            <div class="tabs">
                <div class="tab active" onclick="showTab('login')">Login</div>
                <div class="tab" onclick="showTab('register')">Register</div>
            </div>
            
            <div id="login" class="tab-content active">
                <h2>Login</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="form-group">
                        <label for="login_email">Email:</label>
                        <input type="email" id="login_email" name="email" >
                    </div>
                    
                    <div class="form-group">
                        <label for="login_password">Password:</label>
                        <input type="password" id="login_password" name="password" >
                    </div>
                    
                    <button type="submit">Login</button>
                </form>
            </div>
            
            <div id="register" class="tab-content">
                <h2>Register</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="form-group">
                        <label for="register_name">Name:</label>
                        <input type="text" id="register_name" name="name" >
                    </div>
                    
                    <div class="form-group">
                        <label for="register_email">Email:</label>
                        <input type="email" id="register_email" name="email" >
                    </div>
                    
                    <div class="form-group">
                        <label for="register_password">Password:</label>
                        <input type="password" id="register_password" name="password" >
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password:</label>
                        <input type="password" id="confirm_password" name="confirm_password">
                    </div>
                    
                    <button type="submit">Register</button>
                </form>
            </div>
        <?php endif; ?>
        
        <h3>How This Complete System Works:</h3>
        <ul class="list-disc">
            <li>
                <strong>Registration Flow:</strong> User fills form → Validate data → Check if email exists → Hash password → Save to database → Show success message.
                <br>
                <span class="text-gray-700">In MERN: Similar flow but using Mongoose models and bcrypt for hashing.</span>
            </li>
            <li>
                <strong>Login Flow:</strong> User enters credentials → Validate input → Find user in database → Verify password → Create session → Show welcome message.
                <br>
                <span class="text-gray-700">In MERN: Similar but using JWT tokens or session middleware instead of PHP sessions.</span>
            </li>
            <li>
                <strong>Session Management:</strong> Store user data in <span class="font-mono">$_SESSION</span> after successful login.
                <br>
                <span class="text-gray-700">In MERN: Use JWT tokens, session middleware, or store in database/Redis.</span>
            </li>
            <li>
                <strong>Security:</strong> Password hashing, prepared statements, input validation, and XSS protection.
                <br>
                <span class="text-gray-700">Both PHP and MERN need these security measures for production use.</span>
            </li>
            <li>
                <strong>Error Handling:</strong> Display user-friendly error messages for validation failures.
                <br>
                <span class="text-gray-700">Important for good user experience in both PHP and MERN applications.</span>
            </li>
        </ul>
        
        <h3>What This System Does:</h3>
        <ul>
            <li>✅ User registration with validation</li>
            <li>✅ Secure password hashing</li>
            <li>✅ User login with credential verification</li>
            <li>✅ Session management</li>
            <li>✅ Logout functionality</li>
            <li>✅ Database storage</li>
            <li>✅ Form validation and error handling</li>
        </ul>
        
        <h3>PHP vs MERN Authentication Flow:</h3>
        <table border="1" style="border-collapse: collapse; width: 100%; margin: 10px 0;">
            <tr>
                <th style="padding: 8px; background: #f0f0f0;">Step</th>
                <th style="padding: 8px; background: #f0f0f0;">PHP</th>
                <th style="padding: 8px; background: #f0f0f0;">MERN/Express.js</th>
            </tr>
            <tr>
                <td style="padding: 8px;">Form Submission</td>
                <td style="padding: 8px;"><code>$_POST</code> data</td>
                <td style="padding: 8px;"><code>req.body</code> data</td>
            </tr>
            <tr>
                <td style="padding: 8px;">Validation</td>
                <td style="padding: 8px;">Manual checks</td>
                <td style="padding: 8px;">Joi, Yup, or manual</td>
            </tr>
            <tr>
                <td style="padding: 8px;">Database Query</td>
                <td style="padding: 8px;"><code>PDO prepared statements</code></td>
                <td style="padding: 8px;"><code>Mongoose methods</code></td>
            </tr>
            <tr>
                <td style="padding: 8px;">Password Hashing</td>
                <td style="padding: 8px;"><code>password_hash()</code></td>
                <td style="padding: 8px;"><code>bcrypt.hash()</code></td>
            </tr>
            <tr>
                <td style="padding: 8px;">Session Storage</td>
                <td style="padding: 8px;"><code>$_SESSION</code></td>
                <td style="padding: 8px;"><code>JWT tokens or session middleware</code></td>
            </tr>
            <tr>
                <td style="padding: 8px;">Response</td>
                <td style="padding: 8px;">HTML page with redirect</td>
                <td style="padding: 8px;">JSON response or redirect</td>
            </tr>
        </table>
        
        <h3>Next Steps for Production:</h3>
        <ul>
            <li><strong>Add CSRF protection</strong> - Prevent cross-site request forgery</li>
            <li><strong>Implement rate limiting</strong> - Prevent brute force attacks</li>
            <li><strong>Add password reset functionality</strong> - Email-based reset</li>
            <li><strong>Use HTTPS</strong> - Encrypt all data in transit</li>
            <li><strong>Add logging</strong> - Track login attempts and errors</li>
            <li><strong>Implement account lockout</strong> - Lock accounts after failed attempts</li>
            <li><strong>Add email verification</strong> - Verify email addresses</li>
            <li><strong>Use environment variables</strong> - Secure configuration management</li>
        </ul>
    </div>
    
    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
    </script>
</body>
</html> 