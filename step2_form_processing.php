<?php
/**
 * Step 2: Understanding Form Processing - PHP vs. MERN Stack
 * How to handle form submissions and validate data
 */

session_start();

$errors = [];
$success_message = '';

// Check if form was submitted (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<p style='color: blue;'>📝 Form was submitted!</p>";
    
    // Get form data (with safety checks)
    $username = $_POST['username'] ?? ''; // ?? means "if not set, use empty string"
    $password = $_POST['password'] ?? '';
    
    echo "<p>Username received: " . htmlspecialchars($username) . "</p>";
    // This line prints the password received from the form, but for security, it displays asterisks (*) instead of the actual password characters.
    // str_repeat('*', strlen($password)) creates a string of asterisks with the same length as the password.
    echo "<p>Password received: " . str_repeat('*', strlen($password)) . "</p>";
    
    // Basic validation
    if (empty($username)) {
        $errors[] = "Username is required";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // If no errors, "login" the user
    if (empty($errors)) {
        $_SESSION['user_name'] = $username;
        $_SESSION['user_id'] = rand(1000, 9999); // Random ID for demo
        $success_message = "Login successful!";
    }
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
?>

<h2>Step 2: Form Processing Understanding</h2>

<?php if ($is_logged_in): ?>
    <div style="background: green; color: white; padding: 10px; margin: 10px 0;">
        <h3>✅ Logged In!</h3>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        <p>User ID: <?php echo $_SESSION['user_id']; ?></p>
        <a href="?logout=1" style="color: white;">Logout</a>
    </div>
<?php else: ?>
    <form method="POST" action="">
        <h3>Simple Login Form</h3>
        
        <?php if (!empty($errors)): ?>
            <div style="background: red; color: white; padding: 10px; margin: 10px 0;">
                <h4>❌ Errors:</h4>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div style="background: green; color: white; padding: 10px; margin: 10px 0;">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <div>
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
        </div>
        
        <div style="margin-top: 10px;">
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password">
        </div>
        
        <div style="margin-top: 10px;">
            <button type="submit">Login</button>
        </div>
    </form>
<?php endif; ?>

<h3>How Form Processing Works:</h3>
<ul class="list-disc pl-6">
    <li>
        <strong>PHP:</strong> <span class="font-mono">$_SERVER['REQUEST_METHOD']</span> checks if form was submitted via POST.
        <br>
        <span class="text-gray-700">In MERN: You check <span class="font-mono">req.method === 'POST'</span> in your Express.js route handler.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">$_POST</span> contains all form data sent via POST method.
        <br>
        <span class="text-gray-700">In MERN: Form data is available in <span class="font-mono">req.body</span> (after middleware like <span class="font-mono">express.urlencoded()</span> or <span class="font-mono">express.json()</span>).</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">??</span> (null coalescing operator) safely gets form data with fallback.
        <br>
        <span class="text-gray-700">In MERN: You might use <span class="font-mono">req.body.username || ''</span> or destructuring with defaults.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">htmlspecialchars()</span> prevents XSS attacks by escaping HTML.
        <br>
        <span class="text-gray-700">In MERN: You might use libraries like <span class="font-mono">xss</span> or <span class="font-mono">helmet</span> for security.</span>
    </li>
    <li>
        <strong>Validation:</strong> Check data before using it to prevent errors and security issues.
        <br>
        <span class="text-gray-700">Both PHP and MERN need server-side validation (client-side validation can be bypassed).</span>
    </li>
</ul>

<h3>Key Concepts:</h3>
<ul>
    <li><strong>$_SERVER['REQUEST_METHOD']</strong> - Checks if form was submitted (POST)</li>
    <li><strong>$_POST</strong> - Contains form data sent via POST</li>
    <li><strong>??</strong> - Null coalescing operator (safety check)</li>
    <li><strong>htmlspecialchars()</strong> - Prevents XSS attacks</li>
    <li><strong>Validation</strong> - Check data before using it</li>
</ul>

<h3>PHP vs MERN Form Processing:</h3>
<table border="1" style="border-collapse: collapse; width: 100%; margin: 10px 0;">
    <tr>
        <th style="padding: 8px; background: #f0f0f0;">Concept</th>
        <th style="padding: 8px; background: #f0f0f0;">PHP</th>
        <th style="padding: 8px; background: #f0f0f0;">MERN/Express.js</th>
    </tr>
    <tr>
        <td style="padding: 8px;">Check HTTP Method</td>
        <td style="padding: 8px;"><code>$_SERVER['REQUEST_METHOD'] === 'POST'</code></td>
        <td style="padding: 8px;"><code>req.method === 'POST'</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Get Form Data</td>
        <td style="padding: 8px;"><code>$_POST['username']</code></td>
        <td style="padding: 8px;"><code>req.body.username</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Safe Data Access</td>
        <td style="padding: 8px;"><code>$_POST['username'] ?? ''</code></td>
        <td style="padding: 8px;"><code>req.body.username || ''</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">XSS Protection</td>
        <td style="padding: 8px;"><code>htmlspecialchars($data)</code></td>
        <td style="padding: 8px;"><code>xss(req.body.username)</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Validation</td>
        <td style="padding: 8px;">Manual checks or libraries</td>
        <td style="padding: 8px;">Joi, Yup, or manual checks</td>
    </tr>
</table>

<?php if (isset($_GET['logout'])): ?>
    <script>
        // Clear session and reload
        <?php session_destroy(); ?>
        window.location.href = 'step2_form_processing.php';
    </script>
<?php endif; ?> 