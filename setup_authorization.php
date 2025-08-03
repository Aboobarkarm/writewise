<?php
/**
 * Setup Script for Resource-Level Authorization
 * Ensures the posts table has the user_id column needed for authorization
 */

// Load configuration first
require_once 'config.php';

$host = '127.0.0.1';
$dbname = 'writewise';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>🔧 Setting Up Resource-Level Authorization</h2>";
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Step 1: Check if user_id column exists in posts table
    echo "<h3>🔍 Step 1: Checking Posts Table Structure</h3>";
    
    $stmt = $pdo->query("DESCRIBE posts");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $hasUserId = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'user_id') {
            $hasUserId = true;
            break;
        }
    }
    
    if ($hasUserId) {
        echo "<p style='color: green;'>✅ user_id column already exists in posts table</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ user_id column missing from posts table</p>";
        
        // Step 2: Add user_id column
        echo "<h3>🔧 Step 2: Adding user_id Column</h3>";
        
        try {
            $pdo->exec("ALTER TABLE posts ADD COLUMN user_id INT NOT NULL DEFAULT 1");
            echo "<p style='color: green;'>✅ user_id column added successfully!</p>";
            
            // Step 3: Update existing posts to assign them to user ID 1
            echo "<h3>🔧 Step 3: Assigning Existing Posts to User ID 1</h3>";
            
            $stmt = $pdo->prepare("UPDATE posts SET user_id = 1 WHERE user_id = 0 OR user_id IS NULL");
            $stmt->execute();
            $affectedRows = $stmt->rowCount();
            
            echo "<p style='color: green;'>✅ Updated $affectedRows existing posts to user ID 1</p>";
            
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Error adding user_id column: " . $e->getMessage() . "</p>";
        }
    }
    
    // Step 4: Verify the setup
    echo "<h3>✅ Step 4: Verification</h3>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_posts, COUNT(DISTINCT user_id) as unique_users FROM posts");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<div style='background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>📊 Posts Table Statistics:</h4>";
    echo "<p><strong>Total Posts:</strong> " . $stats['total_posts'] . "</p>";
    echo "<p><strong>Unique Users:</strong> " . $stats['unique_users'] . "</p>";
    echo "</div>";
    
    // Show sample posts with user_id
    echo "<h3>📝 Sample Posts with User IDs:</h3>";
    
    $stmt = $pdo->query("SELECT id, title, user_id FROM posts ORDER BY id LIMIT 5");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($posts)) {
        echo "<table style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th style='border: 1px solid #ddd; padding: 8px;'>Post ID</th>";
        echo "<th style='border: 1px solid #ddd; padding: 8px;'>Title</th>";
        echo "<th style='border: 1px solid #ddd; padding: 8px;'>User ID</th>";
        echo "</tr>";
        
        foreach ($posts as $post) {
            echo "<tr>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $post['id'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($post['title']) . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $post['user_id'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ No posts found in database</p>";
    }
    
    // Step 5: Test authorization functions
    echo "<h3>🧪 Step 5: Testing Authorization Functions</h3>";
    
    // Include authorization functions
    require_once 'resource_auth_functions.php';
    
    // Test with a sample post
    if (!empty($posts)) {
        $testPost = $posts[0];
        $testUserId = 1;
        
        echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>🔍 Testing with Post ID: " . $testPost['id'] . " (User ID: " . $testPost['user_id'] . ")</h4>";
        
        $canEdit = canEditPost($pdo, $testUserId, $testPost['id']);
        $canDelete = canDeletePost($pdo, $testUserId, $testPost['id']);
        
        echo "<p><strong>User ID $testUserId can edit:</strong> " . ($canEdit ? "✅ Yes" : "❌ No") . "</p>";
        echo "<p><strong>User ID $testUserId can delete:</strong> " . ($canDelete ? "✅ Yes" : "❌ No") . "</p>";
        
        // Test with different user ID
        $differentUserId = 2;
        $canEditOther = canEditPost($pdo, $differentUserId, $testPost['id']);
        $canDeleteOther = canDeletePost($pdo, $differentUserId, $testPost['id']);
        
        echo "<p><strong>User ID $differentUserId can edit:</strong> " . ($canEditOther ? "✅ Yes" : "❌ No") . "</p>";
        echo "<p><strong>User ID $differentUserId can delete:</strong> " . ($canDeleteOther ? "✅ Yes" : "❌ No") . "</p>";
        
        echo "</div>";
    }
    
    // Step 6: Summary
    echo "<h3>🎯 Setup Complete!</h3>";
    
    echo "<div style='background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>✅ What's Ready:</h4>";
    echo "<ul>";
    echo "<li><strong>Posts table</strong> - Has user_id column for ownership tracking</li>";
    echo "<li><strong>Authorization functions</strong> - canEditPost() and canDeletePost()</li>";
    echo "<li><strong>Dashboard integration</strong> - Only shows edit/delete for owned posts</li>";
    echo "<li><strong>Page protection</strong> - update.php and delete.php are protected</li>";
    echo "<li><strong>Error handling</strong> - User-friendly messages for unauthorized access</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>🚀 Next Steps:</h4>";
    echo "<ol>";
    echo "<li><strong>Test the system</strong> - Visit <a href='test_authorization.php'>test_authorization.php</a></li>";
    echo "<li><strong>Create posts</strong> - Use different users to create posts</li>";
    echo "<li><strong>Test authorization</strong> - Try editing/deleting posts you don't own</li>";
    echo "<li><strong>Verify UI</strong> - Check that only owned posts show edit/delete buttons</li>";
    echo "</ol>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<h2>Database Error</h2>";
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<p style="margin-top: 20px;">
<a href="dashboard.php" style="color: #007bff; text-decoration: none; font-weight: bold;">← Back to Dashboard</a> |
<a href="test_authorization.php" style="color: #28a745; text-decoration: none; font-weight: bold;">→ Test Authorization</a>
</p> 