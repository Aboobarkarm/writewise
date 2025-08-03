<?php
/**
 * Step 4: Understanding Password Hashing - PHP vs. MERN Stack
 * How to securely store and verify passwords
 */

echo "<h2>Step 4: Password Hashing Understanding</h2>";

// Simulate user registration
$user_password = "MySecretPassword123!";

echo "<h3>1. User Registration Process:</h3>";
echo "<p>User enters password: <strong>" . htmlspecialchars($user_password) . "</strong></p>";

// Hash the password (this is what we store in database)
$hashed_password = password_hash($user_password, PASSWORD_BCRYPT);
echo "<p>Hashed password: <code>" . htmlspecialchars($hashed_password) . "</code></p>";

echo "<p style='color: green;'>✅ Password hashed successfully!</p>";

// Simulate user login
echo "<h3>2. User Login Process:</h3>";

// User enters password again
$login_password = "MySecretPassword123!";
echo "<p>User enters password: <strong>" . htmlspecialchars($login_password) . "</strong></p>";

// Verify the password
$is_correct = password_verify($login_password, $hashed_password);

if ($is_correct) {
    echo "<p style='color: green;'>✅ Password is correct!</p>";
} else {
    echo "<p style='color: red;'>❌ Password is incorrect!</p>";
}

// Test with wrong password
echo "<h3>3. Test with Wrong Password:</h3>";
$wrong_password = "WrongPassword123!";
echo "<p>User enters wrong password: <strong>" . htmlspecialchars($wrong_password) . "</strong></p>";

$is_correct = password_verify($wrong_password, $hashed_password);

if ($is_correct) {
    echo "<p style='color: green;'>✅ Password is correct!</p>";
} else {
    echo "<p style='color: red;'>❌ Password is incorrect!</p>";
}

// Show different hashes for same password
echo "<h3>4. Why Hashing is Secure:</h3>";
echo "<p>Same password, different hashes (salt is different each time):</p>";

for ($i = 1; $i <= 3; $i++) {
    $hash = password_hash($user_password, PASSWORD_BCRYPT);
    echo "<p>Hash " . $i . ": <code>" . htmlspecialchars($hash) . "</code></p>";
}

echo "<p style='color: blue;'>💡 Each hash is different, but all verify correctly!</p>";

// Test password strength
echo "<h3>5. Password Strength Check:</h3>";

function checkPasswordStrength($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "At least 8 characters";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "At least one uppercase letter";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "At least one lowercase letter";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "At least one number";
    }
    
    if (!preg_match('/[!@#$%^&*]/', $password)) {
        $errors[] = "At least one special character (!@#$%^&*)";
    }
    
    return $errors;
}

$test_passwords = [
    "weak",
    "password123",
    "Password123",
    "Password123!",
    "MySecretPassword123!"
];

foreach ($test_passwords as $test_pwd) {
    echo "<h4>Testing: " . htmlspecialchars($test_pwd) . "</h4>";
    $strength_errors = checkPasswordStrength($test_pwd);
    
    if (empty($strength_errors)) {
        echo "<p style='color: green;'>✅ Strong password!</p>";
    } else {
        echo "<p style='color: red;'>❌ Weak password. Missing:</p>";
        echo "<ul>";
        foreach ($strength_errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul>";
    }
}
?>

<h3>How Password Hashing Works:</h3>
<ul class="list-disc pl-6">
    <li>
        <strong>PHP:</strong> <span class="font-mono">password_hash($password, PASSWORD_BCRYPT)</span> creates a secure hash with salt.
        <br>
        <span class="text-gray-700">In MERN: You use <span class="font-mono">bcrypt.hash(password, 10)</span> or <span class="font-mono">bcryptjs.hashSync(password, 10)</span>.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">password_verify($password, $hash)</span> checks if password matches the hash.
        <br>
        <span class="text-gray-700">In MERN: You use <span class="font-mono">bcrypt.compare(password, hash)</span> or <span class="font-mono">bcryptjs.compareSync(password, hash)</span>.</span>
    </li>
    <li>
        <strong>Salt:</strong> Random data added to make each hash unique, even for the same password.
        <br>
        <span class="text-gray-700">Both PHP and MERN automatically generate and store salt with the hash.</span>
    </li>
    <li>
        <strong>One-way Process:</strong> You can't reverse a hash to get the original password.
        <br>
        <span class="text-gray-700">This is why we can only verify passwords, not retrieve them.</span>
    </li>
    <li>
        <strong>Cost Factor:</strong> Controls how computationally expensive the hashing is (default 10-12).
        <br>
        <span class="text-gray-700">Higher cost = more secure but slower. Balance security with performance.</span>
    </li>
</ul>

<h3>Key Password Security Concepts:</h3>
<ul>
    <li><strong>password_hash()</strong> - Creates a secure hash of the password</li>
    <li><strong>password_verify()</strong> - Checks if password matches the hash</li>
    <li><strong>PASSWORD_BCRYPT</strong> - Secure hashing algorithm</li>
    <li><strong>Salt</strong> - Random data added to make hashes unique</li>
    <li><strong>Never store plain text passwords!</strong> - Always hash them</li>
</ul>

<h3>PHP vs MERN Password Hashing:</h3>
<table border="1" style="border-collapse: collapse; width: 100%; margin: 10px 0;">
    <tr>
        <th style="padding: 8px; background: #f0f0f0;">Operation</th>
        <th style="padding: 8px; background: #f0f0f0;">PHP</th>
        <th style="padding: 8px; background: #f0f0f0;">MERN/Node.js</th>
    </tr>
    <tr>
        <td style="padding: 8px;">Hash Password</td>
        <td style="padding: 8px;"><code>password_hash($password, PASSWORD_BCRYPT)</code></td>
        <td style="padding: 8px;"><code>bcrypt.hash(password, 10)</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Verify Password</td>
        <td style="padding: 8px;"><code>password_verify($password, $hash)</code></td>
        <td style="padding: 8px;"><code>bcrypt.compare(password, hash)</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Cost Factor</td>
        <td style="padding: 8px;"><code>PASSWORD_BCRYPT, ['cost' => 12]</code></td>
        <td style="padding: 8px;"><code>bcrypt.hash(password, 12)</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Auto Salt</td>
        <td style="padding: 8px;">✅ Built-in</td>
        <td style="padding: 8px;">✅ Built-in</td>
    </tr>
    <tr>
        <td style="padding: 8px;">Async Support</td>
        <td style="padding: 8px;">❌ Synchronous only</td>
        <td style="padding: 8px;">✅ Both sync and async</td>
    </tr>
</table>

<h3>Why Hashing is Important:</h3>
<ul>
    <li>✅ If database is hacked, attackers can't see real passwords</li>
    <li>✅ Each hash is unique (even for same password)</li>
    <li>✅ One-way process (can't reverse hash to get password)</li>
    <li>✅ Built-in protection against rainbow table attacks</li>
</ul>

<h3>Password Security Best Practices:</h3>
<ul>
    <li><strong>Always hash passwords</strong> - Never store plain text passwords</li>
    <li><strong>Use strong algorithms</strong> - BCRYPT, Argon2, or PBKDF2</li>
    <li><strong>Set appropriate cost factor</strong> - Balance security with performance</li>
    <li><strong>Validate password strength</strong> - Require minimum complexity</li>
    <li><strong>Use HTTPS</strong> - Encrypt passwords in transit</li>
    <li><strong>Implement rate limiting</strong> - Prevent brute force attacks</li>
    <li><strong>Consider password managers</strong> - Encourage users to use them</li>
</ul>

<h3>Common Mistakes to Avoid:</h3>
<ul>
    <li><strong>❌ Storing plain text passwords</strong> - Always hash!</li>
    <li><strong>❌ Using weak hashing (MD5, SHA1)</strong> - Use BCRYPT or better</li>
    <li><strong>❌ Reusing salt</strong> - Each password should have unique salt</li>
    <li><strong>❌ Too low cost factor</strong> - Makes hashing too fast for attackers</li>
    <li><strong>❌ No password validation</strong> - Allow weak passwords</li>
    <li><strong>❌ Sending passwords via email</strong> - Use reset tokens instead</li>
</ul> 