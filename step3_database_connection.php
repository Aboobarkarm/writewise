<?php
/**
 * Step 3: Understanding Database Connection - PHP vs. MERN Stack
 * How to connect to MySQL and run queries safely
 */

// Database configuration
$host = '127.0.0.1';
$dbname = 'writewise';
$username = 'root';
$password = '';

try {
    // Create database connection using PDO (PHP Data Objects)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set error mode to throw exceptions (better error handling)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Step 3: Database Connection Understanding</h2>";
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Test query - get all users
    $stmt = $pdo->query("SELECT * FROM users LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Users in Database:</h3>";
    if (empty($users)) {
        echo "<p>No users found in database.</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Created</th></tr>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['id']) . "</td>";
            echo "<td>" . htmlspecialchars($user['name']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td>" . htmlspecialchars($user['created_at']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Test prepared statement (safe way to run queries with user data)
    echo "<h3>Testing Prepared Statement:</h3>";
    
    // Simulate user input (in real app, this comes from form)
    $test_email = 'test@example.com';
    
    // Prepare statement (prevents SQL injection)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$test_email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<p>Found user: " . htmlspecialchars($user['name']) . "</p>";
    } else {
        echo "<p>No user found with email: " . htmlspecialchars($test_email) . "</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>Database Connection Error</h2>";
    echo "<p style='color: red;'>❌ Connection failed: " . $e->getMessage() . "</p>";
    echo "<p>Make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP is running</li>";
    echo "<li>MySQL service is started</li>";
    echo "<li>Database 'writewise' exists</li>";
    echo "<li>Username and password are correct</li>";
    echo "</ul>";
}
?>

<h3>How Database Connections Work:</h3>
<ul class="list-disc pl-6">
    <li>
        <strong>PHP PDO:</strong> <span class="font-mono">new PDO()</span> creates a database connection object.
        <br>
        <span class="text-gray-700">In MERN: You use <span class="font-mono">mongoose.connect()</span> for MongoDB or <span class="font-mono">mysql2.createConnection()</span> for MySQL.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">$pdo->prepare()</span> creates a prepared statement to prevent SQL injection.
        <br>
        <span class="text-gray-700">In MERN: Mongoose automatically sanitizes queries, or you use parameterized queries with <span class="font-mono">mysql2</span>.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">$stmt->execute([$params])</span> runs the query with parameters.
        <br>
        <span class="text-gray-700">In MERN: You pass parameters directly to Mongoose methods or use <span class="font-mono">connection.execute()</span> with MySQL.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">fetch()</span> gets one row, <span class="font-mono">fetchAll()</span> gets all rows.
        <br>
        <span class="text-gray-700">In MERN: Mongoose returns JavaScript objects, MySQL2 returns arrays or objects depending on configuration.</span>
    </li>
    <li>
        <strong>Error Handling:</strong> Use try-catch blocks to handle database errors gracefully.
        <br>
        <span class="text-gray-700">Both PHP and MERN need proper error handling for database operations.</span>
    </li>
</ul>

<h3>Key Database Concepts:</h3>
<ul>
    <li><strong>PDO</strong> - PHP Data Objects (modern way to connect to databases)</li>
    <li><strong>Prepared Statements</strong> - Safe way to run queries with user data</li>
    <li><strong>SQL Injection</strong> - Security vulnerability (prevented by prepared statements)</li>
    <li><strong>fetchAll()</strong> - Get all results as array</li>
    <li><strong>fetch()</strong> - Get single result</li>
</ul>

<h3>PHP vs MERN Database Operations:</h3>
<table border="1" style="border-collapse: collapse; width: 100%; margin: 10px 0;">
    <tr>
        <th style="padding: 8px; background: #f0f0f0;">Operation</th>
        <th style="padding: 8px; background: #f0f0f0;">PHP PDO</th>
        <th style="padding: 8px; background: #f0f0f0;">MERN/Mongoose</th>
    </tr>
    <tr>
        <td style="padding: 8px;">Connect to Database</td>
        <td style="padding: 8px;"><code>new PDO("mysql:host=...")</code></td>
        <td style="padding: 8px;"><code>mongoose.connect('mongodb://...')</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Find All Records</td>
        <td style="padding: 8px;"><code>$pdo->query("SELECT * FROM users")</code></td>
        <td style="padding: 8px;"><code>User.find({})</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Find by Condition</td>
        <td style="padding: 8px;"><code>$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?")</code></td>
        <td style="padding: 8px;"><code>User.findOne({email: email})</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Insert Record</td>
        <td style="padding: 8px;"><code>$stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)")</code></td>
        <td style="padding: 8px;"><code>new User({name, email}).save()</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Update Record</td>
        <td style="padding: 8px;"><code>$stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?")</code></td>
        <td style="padding: 8px;"><code>User.findByIdAndUpdate(id, {name})</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Delete Record</td>
        <td style="padding: 8px;"><code>$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?")</code></td>
        <td style="padding: 8px;"><code>User.findByIdAndDelete(id)</code></td>
    </tr>
</table>

<h3>Why Use PDO?</h3>
<ul>
    <li>✅ Supports multiple database types (MySQL, PostgreSQL, SQLite)</li>
    <li>✅ Built-in protection against SQL injection</li>
    <li>✅ Better error handling with exceptions</li>
    <li>✅ More modern and secure than old mysql_* functions</li>
</ul>

<h3>Security Best Practices:</h3>
<ul>
    <li><strong>Always use prepared statements</strong> - Never concatenate user input into SQL queries</li>
    <li><strong>Validate and sanitize input</strong> - Check data before using it in queries</li>
    <li><strong>Use proper error handling</strong> - Don't expose database errors to users</li>
    <li><strong>Limit database permissions</strong> - Use accounts with minimal required privileges</li>
    <li><strong>Keep database credentials secure</strong> - Use environment variables, not hardcoded values</li>
</ul> 