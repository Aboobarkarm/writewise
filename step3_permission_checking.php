<?php
/**
 * Step 3: Permission Checking and Route Protection - PHP vs. MERN Stack
 * Implementing middleware functions and protecting routes/resources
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
    
    echo "<h2>Step 3: Permission Checking and Route Protection</h2>";
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Simulate current user (in real app, this comes from session)
    $currentUserId = 1; // Change this to test different users (1=admin, 2=moderator, 3=user)
    
    // Authorization functions (from Step 2)
    function getUserRole($pdo, $userId) {
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['role'] : 'user';
    }
    
    function getUserPermissions($pdo, $userId) {
        $stmt = $pdo->prepare("
            SELECT p.name 
            FROM permissions p 
            JOIN role_permissions rp ON p.id = rp.permission_id 
            JOIN users u ON rp.role = u.role 
            WHERE u.id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    function hasPermission($pdo, $userId, $permission) {
        $permissions = getUserPermissions($pdo, $userId);
        return in_array($permission, $permissions);
    }
    
    function isAdmin($pdo, $userId) {
        return hasPermission($pdo, $userId, 'access_admin');
    }
    
    // Step 1: Create Middleware Functions
    echo "<h3>🔧 Step 1: Creating Authorization Middleware Functions</h3>";
    
    function requireAuth($pdo, $userId) {
        if (!$userId) {
            echo "<div style='background: #ffe6e6; padding: 10px; border: 1px solid red; margin: 10px 0;'>";
            echo "<h4>❌ Access Denied</h4>";
            echo "<p>You must be logged in to access this page.</p>";
            echo "<a href='login.php' style='color: #007bff;'>Login</a>";
            echo "</div>";
            return false;
        }
        return true;
    }
    
    function requirePermission($pdo, $userId, $permission) {
        if (!requireAuth($pdo, $userId)) {
            return false;
        }
        
        if (!hasPermission($pdo, $userId, $permission)) {
            echo "<div style='background: #fff3cd; padding: 10px; border: 1px solid #ffc107; margin: 10px 0;'>";
            echo "<h4>🚫 Permission Denied</h4>";
            echo "<p>You don't have permission to access this feature.</p>";
            echo "<p><strong>Required permission:</strong> $permission</p>";
            echo "<a href='dashboard.php' style='color: #007bff;'>Back to Dashboard</a>";
            echo "</div>";
            return false;
        }
        return true;
    }
    
    function requireRole($pdo, $userId, $role) {
        if (!requireAuth($pdo, $userId)) {
            return false;
        }
        
        $userRole = getUserRole($pdo, $userId);
        if ($userRole !== $role) {
            echo "<div style='background: #fff3cd; padding: 10px; border: 1px solid #ffc107; margin: 10px 0;'>";
            echo "<h4>🚫 Role Required</h4>";
            echo "<p>You need the '$role' role to access this feature.</p>";
            echo "<p><strong>Your role:</strong> $userRole</p>";
            echo "<a href='dashboard.php' style='color: #007bff;'>Back to Dashboard</a>";
            echo "</div>";
            return false;
        }
        return true;
    }
    
    function requireAdmin($pdo, $userId) {
        return requirePermission($pdo, $userId, 'access_admin');
    }
    
    function requireModerator($pdo, $userId) {
        return requirePermission($pdo, $userId, 'moderate_posts');
    }
    
    echo "<p style='color: green;'>✅ Authorization middleware functions created!</p>";
    
    // Step 2: Resource-Level Authorization
    echo "<h3>🔧 Step 2: Resource-Level Authorization Functions</h3>";
    
    function canEditPost($pdo, $userId, $postId) {
        // Check if user owns the post or has admin/moderator permissions
        $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$post) {
            return false; // Post doesn't exist
        }
        
        // User owns the post
        if ($post['user_id'] == $userId) {
            return true;
        }
        
        // Admin or moderator can edit any post
        return hasPermission($pdo, $userId, 'manage_posts');
    }
    
    function canDeletePost($pdo, $userId, $postId) {
        // Check if user owns the post or has delete permissions
        $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$post) {
            return false;
        }
        
        // User owns the post
        if ($post['user_id'] == $userId) {
            return true;
        }
        
        // Admin can delete any post
        return hasPermission($pdo, $userId, 'delete');
    }
    
    function canManageUser($pdo, $userId, $targetUserId) {
        // Check if user is trying to manage themselves
        if ($userId == $targetUserId) {
            return false; // Can't manage yourself
        }
        
        // Check if target user has higher role
        $userRole = getUserRole($pdo, $userId);
        $targetRole = getUserRole($pdo, $targetUserId);
        
        $roleHierarchy = ['user' => 1, 'moderator' => 2, 'admin' => 3];
        
        // Can only manage users with lower or equal role
        if ($roleHierarchy[$userRole] <= $roleHierarchy[$targetRole]) {
            return false;
        }
        
        return hasPermission($pdo, $userId, 'manage_users');
    }
    
    echo "<p style='color: green;'>✅ Resource-level authorization functions created!</p>";
    
    // Step 3: Test Route Protection
    echo "<h3>🧪 Step 3: Testing Route Protection</h3>";
    
    // Get current user info
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
    $stmt->execute([$currentUserId]);
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($currentUser) {
        echo "<div style='background: #e6f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>👤 Current User: " . htmlspecialchars($currentUser['name']) . " (" . htmlspecialchars($currentUser['role']) . ")</h4>";
        echo "<p><strong>User ID:</strong> " . $currentUser['id'] . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($currentUser['email']) . "</p>";
        echo "</div>";
    }
    
    // Test different protected routes
    echo "<h4>🔒 Testing Protected Routes:</h4>";
    
    $routes = [
        'Admin Panel' => function() use ($pdo, $currentUserId) { return requireAdmin($pdo, $currentUserId); },
        'Moderator Panel' => function() use ($pdo, $currentUserId) { return requireModerator($pdo, $currentUserId); },
        'User Management' => function() use ($pdo, $currentUserId) { return requirePermission($pdo, $currentUserId, 'manage_users'); },
        'Post Management' => function() use ($pdo, $currentUserId) { return requirePermission($pdo, $currentUserId, 'manage_posts'); },
        'Analytics Dashboard' => function() use ($pdo, $currentUserId) { return requirePermission($pdo, $currentUserId, 'view_analytics'); }
    ];
    
    foreach ($routes as $routeName => $checkFunction) {
        echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
        echo "<h5>🔐 $routeName</h5>";
        
        $hasAccess = $checkFunction();
        
        if ($hasAccess) {
            echo "<p style='color: green;'>✅ Access granted! You can view this page.</p>";
            echo "<a href='#' style='color: #28a745;'>View $routeName</a>";
        } else {
            echo "<p style='color: red;'>❌ Access denied! You don't have permission.</p>";
        }
        echo "</div>";
    }
    
    // Step 4: Test Resource-Level Authorization
    echo "<h3>🧪 Step 4: Testing Resource-Level Authorization</h3>";
    
    // Create some sample posts for testing
    $samplePosts = [
        ['Sample Post 1', $currentUserId], // Own post
        ['Sample Post 2', 2], // Other user's post
        ['Sample Post 3', 3]  // Another user's post
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO posts (title, content, user_id) VALUES (?, ?, ?)");
    foreach ($samplePosts as $post) {
        $stmt->execute([$post[0], 'Sample content for ' . $post[0], $post[1]]);
    }
    
    // Test resource permissions
    $stmt = $pdo->query("SELECT id, title, user_id FROM posts ORDER BY id DESC LIMIT 3");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h4>📝 Testing Post Permissions:</h4>";
    
    foreach ($posts as $post) {
        echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
        echo "<h5>📄 " . htmlspecialchars($post['title']) . "</h5>";
        echo "<p><strong>Post ID:</strong> " . $post['id'] . "</p>";
        echo "<p><strong>Owner ID:</strong> " . $post['user_id'] . "</p>";
        
        $canEdit = canEditPost($pdo, $currentUserId, $post['id']);
        $canDelete = canDeletePost($pdo, $currentUserId, $post['id']);
        
        echo "<div style='font-size: 0.9em;'>";
        echo "<span style='margin-right: 15px;'>";
        echo $canEdit ? "✅ Can Edit" : "❌ Cannot Edit";
        echo "</span>";
        echo "<span>";
        echo $canDelete ? "✅ Can Delete" : "❌ Cannot Delete";
        echo "</span>";
        echo "</div>";
        
        if ($canEdit) {
            echo "<a href='#' style='color: #007bff; margin-right: 10px;'>Edit Post</a>";
        }
        if ($canDelete) {
            echo "<a href='#' style='color: #dc3545;'>Delete Post</a>";
        }
        echo "</div>";
    }
    
    // Step 5: Create a Protected Page Example
    echo "<h3>🔧 Step 5: Protected Page Example</h3>";
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>📄 Example: Admin Panel Page</h4>";
    
    // Simulate admin panel access
    if (requireAdmin($pdo, $currentUserId)) {
        echo "<div style='background: #e6ffe6; padding: 15px; border: 2px solid green; border-radius: 5px;'>";
        echo "<h5>🔧 Admin Panel</h5>";
        echo "<p>Welcome to the admin panel! Here you can:</p>";
        echo "<ul>";
        echo "<li>Manage all users</li>";
        echo "<li>View system analytics</li>";
        echo "<li>Configure site settings</li>";
        echo "<li>Manage roles and permissions</li>";
        echo "</ul>";
        echo "<button style='background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 4px; margin-right: 10px;'>Manage Users</button>";
        echo "<button style='background: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; margin-right: 10px;'>View Analytics</button>";
        echo "<button style='background: #6f42c1; color: white; padding: 8px 16px; border: none; border-radius: 4px;'>Settings</button>";
        echo "</div>";
    }
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<h2>Database Error</h2>";
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<h3>How Permission Checking Works:</h3>
<ul class="list-disc pl-6">
    <li>
        <strong>Middleware Functions:</strong> Reusable functions that check permissions before allowing access.
        <br>
        <span class="text-gray-700">In MERN: Express middleware functions that run before route handlers.</span>
    </li>
    <li>
        <strong>Route Protection:</strong> Check permissions at the beginning of each protected page/route.
        <br>
        <span class="text-gray-700">In MERN: Use middleware in route definitions or app.use() for global protection.</span>
    </li>
    <li>
        <strong>Resource-Level Authorization:</strong> Check if user owns the resource or has permission to access it.
        <br>
        <span class="text-gray-700">Both PHP and MERN need to check ownership and permissions for specific resources.</span>
    </li>
    <li>
        <strong>Graceful Denial:</strong> Show user-friendly error messages when access is denied.
        <br>
        <span class="text-gray-700">Important for good user experience in both PHP and MERN applications.</span>
    </li>
    <li>
        <strong>Hierarchical Permissions:</strong> Higher roles can access lower role features.
        <br>
        <span class="text-gray-700">Implement role hierarchy to simplify permission management.</span>
    </li>
</ul>

<h3>Key Permission Checking Concepts:</h3>
<ul>
    <li><strong>Middleware Functions</strong> - Reusable authorization checks</li>
    <li><strong>Route Protection</strong> - Prevent unauthorized access to pages</li>
    <li><strong>Resource Ownership</strong> - Check if user owns the resource</li>
    <li><strong>Permission Hierarchy</strong> - Higher roles inherit lower permissions</li>
    <li><strong>Graceful Error Handling</strong> - User-friendly access denied messages</li>
</ul>

<h3>PHP vs MERN Permission Checking:</h3>
<table border="1" style="border-collapse: collapse; width: 100%; margin: 10px 0;">
    <tr>
        <th style="padding: 8px; background: #f0f0f0;">Function</th>
        <th style="padding: 8px; background: #f0f0f0;">PHP</th>
        <th style="padding: 8px; background: #f0f0f0;">MERN/Express.js</th>
    </tr>
    <tr>
        <td style="padding: 8px;">Require Auth</td>
        <td style="padding: 8px;"><code>requireAuth($pdo, $userId)</code></td>
        <td style="padding: 8px;"><code>app.use(requireAuth)</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Require Permission</td>
        <td style="padding: 8px;"><code>requirePermission($pdo, $userId, 'delete')</code></td>
        <td style="padding: 8px;"><code>app.use('/admin', requirePermission('delete'))</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Resource Check</td>
        <td style="padding: 8px;"><code>canEditPost($pdo, $userId, $postId)</code></td>
        <td style="padding: 8px;"><code>canEditPost(req.user.id, req.params.postId)</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Error Response</td>
        <td style="padding: 8px;"><code>echo "Access denied"</code></td>
        <td style="padding: 8px;"><code>res.status(403).json({error: "Access denied"})</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Redirect</td>
        <td style="padding: 8px;"><code>header('Location: login.php')</code></td>
        <td style="padding: 8px;"><code>res.redirect('/login')</code></td>
    </tr>
</table>

<h3>Permission Checking Best Practices:</h3>
<ul>
    <li><strong>Check permissions early</strong> - Validate access before processing requests</li>
    <li><strong>Use descriptive error messages</strong> - Tell users what permission they need</li>
    <li><strong>Log access attempts</strong> - Track who tries to access what</li>
    <li><strong>Cache permission results</strong> - Store permissions in session to avoid database queries</li>
    <li><strong>Implement role hierarchy</strong> - Higher roles automatically get lower permissions</li>
    <li><strong>Check resource ownership</strong> - Users should only access their own resources</li>
</ul>

<h3>Common Permission Patterns:</h3>
<ul>
    <li><strong>CRUD Operations:</strong> Create, Read, Update, Delete permissions</li>
    <li><strong>Resource Ownership:</strong> Users can only access their own resources</li>
    <li><strong>Role-Based Access:</strong> Different roles have different access levels</li>
    <li><strong>Time-Based Access:</strong> Permissions that expire or are time-limited</li>
    <li><strong>Conditional Access:</strong> Permissions based on user state or conditions</li>
</ul>

<p style="margin-top: 20px;">
    <strong>Test different users:</strong> Change the <code>$currentUserId</code> variable to test with different users (1=admin, 2=moderator, 3=user)!
</p>

<p style="margin-top: 20px;">
    <a href="step4_middleware_implementation.php" style="color: #007bff; text-decoration: none; font-weight: bold;">→ Next: Step 4 - Middleware Implementation</a>
</p> 