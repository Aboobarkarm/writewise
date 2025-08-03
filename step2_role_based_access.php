<?php
/**
 * Step 2: Role-Based Access Control (RBAC) - PHP vs. MERN Stack
 * Implementing user roles in database and application
 */

// Database connection
$host = '127.0.0.1';
$dbname = 'writewise';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Step 2: Role-Based Access Control (RBAC)</h2>";
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
    
    // Step 1: Add role column to users table if it doesn't exist
    echo "<h3>🔧 Step 1: Adding Role Column to Users Table</h3>";
    
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('admin', 'moderator', 'user') DEFAULT 'user'");
        echo "<p style='color: green;'>✅ Role column added to users table!</p>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            echo "<p style='color: blue;'>ℹ️ Role column already exists in users table.</p>";
        } else {
            echo "<p style='color: red;'>❌ Error adding role column: " . $e->getMessage() . "</p>";
        }
    }
    
    // Step 2: Create permissions table
    echo "<h3>🔧 Step 2: Creating Permissions Table</h3>";
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS permissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert default permissions
    $permissions = [
        ['read', 'Can read posts and content'],
        ['write', 'Can create and edit posts'],
        ['delete', 'Can delete posts'],
        ['moderate_posts', 'Can moderate and approve posts'],
        ['manage_users', 'Can manage user accounts'],
        ['manage_posts', 'Can manage all posts'],
        ['access_admin', 'Can access admin panel'],
        ['view_analytics', 'Can view site analytics']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO permissions (name, description) VALUES (?, ?)");
    foreach ($permissions as $permission) {
        $stmt->execute($permission);
    }
    
    echo "<p style='color: green;'>✅ Permissions table created and populated!</p>";
    
    // Step 3: Create role_permissions table (many-to-many relationship)
    echo "<h3>🔧 Step 3: Creating Role-Permissions Mapping</h3>";
    
    // This code creates the 'role_permissions' table if it doesn't already exist.
    // The table maps roles (like 'admin', 'moderator', 'user') to permission IDs, establishing a many-to-many relationship.
    // Each row links a role to a permission, with a timestamp for when the mapping was created.
    // The primary key ensures each role-permission pair is unique.
    // The foreign key enforces referential integrity with the 'permissions' table, and deletes mappings if the permission is removed.
    $pdo->exec("CREATE TABLE IF NOT EXISTS role_permissions (
        role VARCHAR(20) NOT NULL,
        permission_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (role, permission_id),
        FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
    )");
    
    echo "<p style='color: green;'>✅ Role-permissions mapping table created!</p>";
    
    // Step 4: Insert role-permission mappings
    echo "<h3>🔧 Step 4: Setting Up Role-Permission Mappings</h3>";
    
    // Clear existing mappings
    $pdo->exec("DELETE FROM role_permissions");
    
    // Get permission IDs
    $stmt = $pdo->query("SELECT id, name FROM permissions");
    $permissionMap = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $permissionMap[$row['name']] = $row['id'];
    }
    
    // Define role permissions
    $rolePermissions = [
        'user' => ['read', 'write'],
        'moderator' => ['read', 'write', 'moderate_posts'],
        'admin' => ['read', 'write', 'delete', 'moderate_posts', 'manage_users', 'manage_posts', 'access_admin', 'view_analytics']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO role_permissions (role, permission_id) VALUES (?, ?)");
    foreach ($rolePermissions as $role => $permissions) {
        foreach ($permissions as $permission) {
            if (isset($permissionMap[$permission])) {
                $stmt->execute([$role, $permissionMap[$permission]]);
            }
        }
    }
    
    echo "<p style='color: green;'>✅ Role-permission mappings created!</p>";
    
    // Step 5: Create authorization functions
    echo "<h3>🔧 Step 5: Creating Authorization Functions</h3>";
    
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
    
    function hasRole($pdo, $userId, $role) {
        $userRole = getUserRole($pdo, $userId);
        return $userRole === $role;
    }
    
    function hasPermission($pdo, $userId, $permission) {
        $permissions = getUserPermissions($pdo, $userId);
        return in_array($permission, $permissions);
    }
    
    function isAdmin($pdo, $userId) {
        return hasRole($pdo, $userId, 'admin');
    }
    
    function isModerator($pdo, $userId) {
        return hasRole($pdo, $userId, 'moderator');
    }
    
    echo "<p style='color: green;'>✅ Authorization functions created!</p>";
    
    // Step 6: Test with sample users
    echo "<h3>🧪 Step 6: Testing Authorization System</h3>";
    
    // Create test users if they don't exist
    $testUsers = [
        ['admin@test.com', 'Admin User', 'admin'],
        ['moderator@test.com', 'Moderator User', 'moderator'],
        ['user@test.com', 'Regular User', 'user']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (email, name, role) VALUES (?, ?, ?)");
    foreach ($testUsers as $user) {
        $stmt->execute($user);
    }
    
    // Test authorization for each user
    $stmt = $pdo->query("SELECT id, name, email, role FROM users WHERE email LIKE '%@test.com' ORDER BY role");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>📊 Authorization Test Results:</h4>";
    
    foreach ($users as $user) {
        echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
        echo "<h5>👤 " . htmlspecialchars($user['name']) . " (" . htmlspecialchars($user['role']) . ")</h5>";
        
        $permissions = getUserPermissions($pdo, $user['id']);
        echo "<p><strong>Permissions:</strong> " . implode(', ', $permissions) . "</p>";
        
        // Test specific permissions
        $tests = [
            'Is Admin?' => isAdmin($pdo, $user['id']),
            'Is Moderator?' => isModerator($pdo, $user['id']),
            'Can Read?' => hasPermission($pdo, $user['id'], 'read'),
            'Can Write?' => hasPermission($pdo, $user['id'], 'write'),
            'Can Delete?' => hasPermission($pdo, $user['id'], 'delete'),
            'Can Moderate?' => hasPermission($pdo, $user['id'], 'moderate_posts'),
            'Can Manage Users?' => hasPermission($pdo, $user['id'], 'manage_users'),
            'Can Access Admin?' => hasPermission($pdo, $user['id'], 'access_admin')
        ];
        
        echo "<div style='font-size: 0.9em;'>";
        foreach ($tests as $test => $result) {
            $color = $result ? 'green' : 'red';
            $icon = $result ? '✅' : '❌';
            echo "<span style='color: $color; margin-right: 15px;'>$icon $test</span>";
        }
        echo "</div>";
        echo "</div>";
    }
    echo "</div>";
    
    // Step 7: Show database structure
    echo "<h3>🗄️ Step 7: Database Structure Overview</h3>";
    
    echo "<div style='background: #e6f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>📋 Tables Created:</h4>";
    echo "<ul>";
    echo "<li><strong>users</strong> - User accounts with role column</li>";
    echo "<li><strong>permissions</strong> - Available permissions in the system</li>";
    echo "<li><strong>role_permissions</strong> - Maps roles to permissions</li>";
    echo "</ul>";
    
    echo "<h4>🔗 Relationships:</h4>";
    echo "<ul>";
    echo "<li>users.role → role_permissions.role</li>";
    echo "<li>role_permissions.permission_id → permissions.id</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<h2>Database Error</h2>";
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<h3>How RBAC Works:</h3>
<ul class="list-disc pl-6">
    <li>
        <strong>Database Design:</strong> Three tables work together to manage roles and permissions.
        <br>
        <span class="text-gray-700">In MERN: Similar structure with Mongoose schemas for User, Role, and Permission models.</span>
    </li>
    <li>
        <strong>Role Assignment:</strong> Each user has a role (admin, moderator, user) stored in the users table.
        <br>
        <span class="text-gray-700">In MERN: Store role in user document or separate role reference.</span>
    </li>
    <li>
        <strong>Permission Mapping:</strong> Roles are mapped to specific permissions through the role_permissions table.
        <br>
        <span class="text-gray-700">In MERN: Use arrays of permissions in role documents or separate permission collections.</span>
    </li>
    <li>
        <strong>Authorization Checks:</strong> Functions check user permissions before allowing actions.
        <br>
        <span class="text-gray-700">In MERN: Middleware functions check permissions before allowing route access.</span>
    </li>
    <li>
        <strong>Flexible System:</strong> Easy to add new roles and permissions without changing code.
        <br>
        <span class="text-gray-700">Both PHP and MERN can implement dynamic permission systems.</span>
    </li>
</ul>

<h3>Key RBAC Concepts:</h3>
<ul>
    <li><strong>Users</strong> - Individual accounts with assigned roles</li>
    <li><strong>Roles</strong> - Groups of permissions (admin, moderator, user)</li>
    <li><strong>Permissions</strong> - Specific actions users can perform</li>
    <li><strong>Role-Permission Mapping</strong> - Links roles to their allowed permissions</li>
    <li><strong>Authorization Functions</strong> - Check if user can perform specific actions</li>
</ul>

<h3>PHP vs MERN RBAC Implementation:</h3>
<table border="1" style="border-collapse: collapse; width: 100%; margin: 10px 0;">
    <tr>
        <th style="padding: 8px; background: #f0f0f0;">Component</th>
        <th style="padding: 8px; background: #f0f0f0;">PHP</th>
        <th style="padding: 8px; background: #f0f0f0;">MERN/Mongoose</th>
    </tr>
    <tr>
        <td style="padding: 8px;">User Model</td>
        <td style="padding: 8px;"><code>users table with role column</code></td>
        <td style="padding: 8px;"><code>User schema with role field</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Permissions</td>
        <td style="padding: 8px;"><code>permissions table</code></td>
        <td style="padding: 8px;"><code>Permission schema or enum</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Role Mapping</td>
        <td style="padding: 8px;"><code>role_permissions junction table</code></td>
        <td style="padding: 8px;"><code>Role schema with permissions array</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Check Permissions</td>
        <td style="padding: 8px;"><code>hasPermission($pdo, $userId, $permission)</code></td>
        <td style="padding: 8px;"><code>user.hasPermission('delete')</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Middleware</td>
        <td style="padding: 8px;"><code>requirePermission($permission)</code></td>
        <td style="padding: 8px;"><code>checkPermission('delete')</code></td>
    </tr>
</table>

<h3>RBAC Best Practices:</h3>
<ul>
    <li><strong>Use descriptive permission names</strong> - 'delete_posts' vs 'delete'</li>
    <li><strong>Implement role hierarchy</strong> - Admin inherits moderator permissions</li>
    <li><strong>Cache permission checks</strong> - Store permissions in session/cache</li>
    <li><strong>Log permission changes</strong> - Track who changes what permissions</li>
    <li><strong>Use least privilege principle</strong> - Give minimum permissions needed</li>
    <li><strong>Regular permission audits</strong> - Review and clean up unused permissions</li>
</ul>

<h3>Next Steps:</h3>
<ul>
    <li><strong>Create middleware functions</strong> - Reusable permission checks</li>
    <li><strong>Implement route protection</strong> - Protect specific pages/features</li>
    <li><strong>Add resource-level authorization</strong> - Check ownership of specific resources</li>
    <li><strong>Create admin interface</strong> - Manage roles and permissions</li>
    <li><strong>Add permission caching</strong> - Improve performance</li>
</ul>

<p style="margin-top: 20px;">
    <a href="step3_permission_checking.php" style="color: #007bff; text-decoration: none; font-weight: bold;">→ Next: Step 3 - Permission Checking and Route Protection</a>
</p> 