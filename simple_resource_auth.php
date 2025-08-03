<?php
/**
 * Simple Resource-Level Authorization in PHP
 * Goal: Users can only edit/delete their own resources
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
    
    echo "<h2>🔐 Simple Resource-Level Authorization</h2>";
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Simulate current logged-in user (in real app, this comes from session)
    $currentUserId = 1; // Change this to test different users
    
    // Step 1: Simple Resource Authorization Functions
    echo "<h3>🔧 Step 1: Creating Simple Resource Authorization Functions</h3>";
    
    function canEditPost($pdo, $userId, $postId) {
        // Check if user owns the post
        $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$post) {
            return false; // Post doesn't exist
        }
        
        // User can only edit their own posts
        return $post['user_id'] == $userId;
    }
    
    function canDeletePost($pdo, $userId, $postId) {
        // Check if user owns the post
        $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$post) {
            return false; // Post doesn't exist
        }
        
        // User can only delete their own posts
        return $post['user_id'] == $userId;
    }
    
    function canEditComment($pdo, $userId, $commentId) {
        // Check if user owns the comment
        $stmt = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
        $stmt->execute([$commentId]);
        $comment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$comment) {
            return false; // Comment doesn't exist
        }
        
        // User can only edit their own comments
        return $comment['user_id'] == $userId;
    }
    
    function canDeleteComment($pdo, $userId, $commentId) {
        // Check if user owns the comment
        $stmt = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
        $stmt->execute([$commentId]);
        $comment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$comment) {
            return false; // Comment doesn't exist
        }
        
        // User can only delete their own comments
        return $comment['user_id'] == $userId;
    }
    
    echo "<p style='color: green;'>✅ Simple resource authorization functions created!</p>";
    
    // Step 2: Create sample data for testing
    echo "<h3>🔧 Step 2: Creating Sample Data for Testing</h3>";
    
    // Create sample posts for different users
    $samplePosts = [
        ['My First Post', 'This is my first post content.', 1], // User 1's post
        ['Another Post', 'This is another post content.', 2],   // User 2's post
        ['Third Post', 'This is the third post content.', 3],   // User 3's post
        ['My Second Post', 'This is my second post content.', 1] // User 1's second post
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO posts (title, content, user_id) VALUES (?, ?, ?)");
    foreach ($samplePosts as $post) {
        $stmt->execute($post);
    }
    
    echo "<p style='color: green;'>✅ Sample posts created for testing!</p>";
    
    // Step 3: Test Resource Authorization
    echo "<h3>🧪 Step 3: Testing Resource Authorization</h3>";
    
    // Get current user info
    $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
    $stmt->execute([$currentUserId]);
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($currentUser) {
        echo "<div style='background: #e6f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>👤 Current User: " . htmlspecialchars($currentUser['name']) . "</h4>";
        echo "<p><strong>User ID:</strong> " . $currentUser['id'] . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($currentUser['email']) . "</p>";
        echo "</div>";
    }
    
    // Get all posts and test authorization
    $stmt = $pdo->query("SELECT id, title, user_id FROM posts ORDER BY id");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h4>📝 Testing Post Authorization:</h4>";
    
    foreach ($posts as $post) {
        echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
        echo "<h5>📄 " . htmlspecialchars($post['title']) . "</h5>";
        echo "<p><strong>Post ID:</strong> " . $post['id'] . "</p>";
        echo "<p><strong>Owner ID:</strong> " . $post['user_id'] . "</p>";
        
        $canEdit = canEditPost($pdo, $currentUserId, $post['id']);
        $canDelete = canDeletePost($pdo, $currentUserId, $post['id']);
        
        // Visual indicators
        if ($post['user_id'] == $currentUserId) {
            echo "<p style='color: green; font-weight: bold;'>✅ This is YOUR post</p>";
        } else {
            echo "<p style='color: red; font-weight: bold;'>❌ This is someone else's post</p>";
        }
        
        echo "<div style='font-size: 0.9em; margin: 10px 0;'>";
        echo "<span style='margin-right: 15px;'>";
        echo $canEdit ? "✅ Can Edit" : "❌ Cannot Edit";
        echo "</span>";
        echo "<span>";
        echo $canDelete ? "✅ Can Delete" : "❌ Cannot Delete";
        echo "</span>";
        echo "</div>";
        
        // Action buttons (only show if user has permission)
        echo "<div style='margin-top: 10px;'>";
        if ($canEdit) {
            echo "<button style='background: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; margin-right: 10px;'>Edit Post</button>";
        } else {
            echo "<button style='background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; margin-right: 10px;' disabled>Edit Post</button>";
        }
        
        if ($canDelete) {
            echo "<button style='background: #dc3545; color: white; padding: 8px 16px; border: none; border-radius: 4px;'>Delete Post</button>";
        } else {
            echo "<button style='background: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px;' disabled>Delete Post</button>";
        }
        echo "</div>";
        echo "</div>";
    }
    
    // Step 4: Show the Simple Authorization Logic
    echo "<h3>💡 Step 4: Understanding the Simple Authorization Logic</h3>";
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>🔍 How It Works:</h4>";
    echo "<ol>";
    echo "<li><strong>Get Resource Owner:</strong> Query database to find who owns the resource</li>";
    echo "<li><strong>Compare User IDs:</strong> Check if current user ID matches resource owner ID</li>";
    echo "<li><strong>Return Result:</strong> Allow action only if user owns the resource</li>";
    echo "</ol>";
    
    echo "<h4>📝 Simple Code Pattern:</h4>";
    echo "<pre style='background: #e9ecef; padding: 10px; border-radius: 4px;'>";
    echo "function canEditPost(\$pdo, \$userId, \$postId) {\n";
    echo "    // 1. Get post owner\n";
    echo "    \$stmt = \$pdo->prepare(\"SELECT user_id FROM posts WHERE id = ?\");\n";
    echo "    \$stmt->execute([\$postId]);\n";
    echo "    \$post = \$stmt->fetch(PDO::FETCH_ASSOC);\n";
    echo "    \n";
    echo "    // 2. Check if user owns the post\n";
    echo "    return \$post['user_id'] == \$userId;\n";
    echo "}";
    echo "</pre>";
    echo "</div>";
    
    // Step 5: Real-World Usage Examples
    echo "<h3>🌍 Step 5: Real-World Usage Examples</h3>";
    
    echo "<div style='background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>📄 Example 1: Edit Post Page</h4>";
    echo "<pre style='background: #e9ecef; padding: 10px; border-radius: 4px;'>";
    echo "// edit_post.php\n";
    echo "\$postId = \$_GET['id'];\n";
    echo "\$currentUserId = \$_SESSION['user_id'];\n";
    echo "\n";
    echo "// Check if user can edit this post\n";
    echo "if (!canEditPost(\$pdo, \$currentUserId, \$postId)) {\n";
    echo "    echo \"❌ You can only edit your own posts!\";\n";
    echo "    exit();\n";
    echo "}\n";
    echo "\n";
    echo "// User can edit - show edit form\n";
    echo "echo \"✅ You can edit this post!\";";
    echo "</pre>";
    echo "</div>";
    
    echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>🗑️ Example 2: Delete Post Action</h4>";
    echo "<pre style='background: #e9ecef; padding: 10px; border-radius: 4px;'>";
    echo "// delete_post.php\n";
    echo "\$postId = \$_POST['post_id'];\n";
    echo "\$currentUserId = \$_SESSION['user_id'];\n";
    echo "\n";
    echo "// Check if user can delete this post\n";
    echo "if (!canDeletePost(\$pdo, \$currentUserId, \$postId)) {\n";
    echo "    echo \"❌ You can only delete your own posts!\";\n";
    echo "    exit();\n";
    echo "}\n";
    echo "\n";
    echo "// User can delete - proceed with deletion\n";
    echo "\$stmt = \$pdo->prepare(\"DELETE FROM posts WHERE id = ?\");\n";
    echo "\$stmt->execute([\$postId]);\n";
    echo "echo \"✅ Post deleted successfully!\";";
    echo "</pre>";
    echo "</div>";
    
    echo "<div style='background: #e6f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>🎨 Example 3: Conditional UI</h4>";
    echo "<pre style='background: #e9ecef; padding: 10px; border-radius: 4px;'>";
    echo "// In your HTML/PHP template\n";
    echo "&lt;?php foreach (\$posts as \$post): ?&gt;\n";
    echo "    &lt;div class=\"post\"&gt;\n";
    echo "        &lt;h3&gt;&lt;?php echo htmlspecialchars(\$post['title']); ?&gt;&lt;/h3&gt;\n";
    echo "        &lt;p&gt;&lt;?php echo htmlspecialchars(\$post['content']); ?&gt;&lt;/p&gt;\n";
    echo "        \n";
    echo "        &lt;?php if (canEditPost(\$pdo, \$currentUserId, \$post['id'])): ?&gt;\n";
    echo "            &lt;a href=\"edit_post.php?id=&lt;?php echo \$post['id']; ?&gt;\"&gt;Edit&lt;/a&gt;\n";
    echo "        &lt;?php endif; ?&gt;\n";
    echo "        \n";
    echo "        &lt;?php if (canDeletePost(\$pdo, \$currentUserId, \$post['id'])): ?&gt;\n";
    echo "            &lt;button onclick=\"deletePost(&lt;?php echo \$post['id']; ?&gt;)\"&gt;Delete&lt;/button&gt;\n";
    echo "        &lt;?php endif; ?&gt;\n";
    echo "    &lt;/div&gt;\n";
    echo "&lt;?php endforeach; ?&gt;";
    echo "</pre>";
    echo "</div>";
    
    // Step 6: Security Best Practices
    echo "<h3>🔒 Step 6: Security Best Practices</h3>";
    
    echo "<div style='background: #ffe6e6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>✅ DO:</h4>";
    echo "<ul>";
    echo "<li><strong>Always check ownership server-side</strong> - Never trust client-side checks</li>";
    echo "<li><strong>Use prepared statements</strong> - Prevent SQL injection</li>";
    echo "<li><strong>Validate input</strong> - Check that post_id is a valid number</li>";
    echo "<li><strong>Log access attempts</strong> - Track who tries to access what</li>";
    echo "<li><strong>Show clear error messages</strong> - Tell users why access was denied</li>";
    echo "</ul>";
    
    echo "<h4>❌ DON'T:</h4>";
    echo "<ul>";
    echo "<li><strong>Rely on client-side checks</strong> - These can be bypassed</li>";
    echo "<li><strong>Use user input directly in queries</strong> - Always use prepared statements</li>";
    echo "<li><strong>Show sensitive information</strong> - Don't reveal other users' data</li>";
    echo "<li><strong>Assume user is logged in</strong> - Always check session</li>";
    echo "<li><strong>Forget to handle errors</strong> - Always handle database errors gracefully</li>";
    echo "</ul>";
    echo "</div>";
    
    // Step 7: Testing Different Users
    echo "<h3>🧪 Step 7: Test with Different Users</h3>";
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>🔄 How to Test:</h4>";
    echo "<p>Change the <code>\$currentUserId</code> variable at the top of this file to test with different users:</p>";
    echo "<ul>";
    echo "<li><strong>User 1:</strong> <code>\$currentUserId = 1;</code> - Can edit/delete posts 1 and 4</li>";
    echo "<li><strong>User 2:</strong> <code>\$currentUserId = 2;</code> - Can edit/delete post 2</li>";
    echo "<li><strong>User 3:</strong> <code>\$currentUserId = 3;</code> - Can edit/delete post 3</li>";
    echo "</ul>";
    echo "<p><strong>Try it:</strong> Change the user ID and refresh the page to see how authorization changes!</p>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<h2>Database Error</h2>";
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<h3>🎯 **Summary: Simple Resource-Level Authorization</h3>

<div style="background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;">
<h4>✅ **What We Achieved:**</h4>
<ul>
<li><strong>Users can only edit their own posts</strong> - Ownership check prevents unauthorized editing</li>
<li><strong>Users can only delete their own posts</strong> - Same ownership check for deletion</li>
<li><strong>Simple and effective</strong> - Just compare user IDs</li>
<li><strong>Easy to understand</strong> - Clear logic that's easy to maintain</li>
<li><strong>Secure</strong> - Server-side checks prevent bypassing</li>
</ul>
</div>

<div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;">
<h4>🔧 **Key Functions Created:**</h4>
<ul>
<li><code>canEditPost($pdo, $userId, $postId)</code> - Check if user can edit a post</li>
<li><code>canDeletePost($pdo, $userId, $postId)</code> - Check if user can delete a post</li>
<li><code>canEditComment($pdo, $userId, $commentId)</code> - Check if user can edit a comment</li>
<li><code>canDeleteComment($pdo, $userId, $commentId)</code> - Check if user can delete a comment</li>
</ul>
</div>

<div style="background: #e6f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;">
<h4>🚀 **How to Use in Your App:**</h4>
<ol>
<li><strong>Include the functions</strong> in your pages</li>
<li><strong>Check permissions</strong> before allowing actions</li>
<li><strong>Show/hide UI elements</strong> based on permissions</li>
<li><strong>Handle errors gracefully</strong> when access is denied</li>
</ol>
</div>

<p style="margin-top: 20px;">
<strong>🎉 You now have a simple, secure resource-level authorization system!</strong>
</p>

<p style="margin-top: 20px;">
<a href="step1_basic_authorization.php" style="color: #007bff; text-decoration: none; font-weight: bold;">← Back to Authorization Learning</a>
</p> 