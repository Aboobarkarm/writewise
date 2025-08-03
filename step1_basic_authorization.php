<?php
/**
 * Step 1: Basic Authorization Concepts - PHP vs. MERN Stack
 * Understanding the difference between Authentication and Authorization
 */

session_start();

// Simulate different user types for demonstration
$users = [
    'admin' => [
        'id' => 1,
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'role' => 'admin',
        'permissions' => ['read', 'write', 'delete', 'manage_users', 'manage_posts']
    ],
    'moderator' => [
        'id' => 2,
        'name' => 'Moderator User',
        'email' => 'moderator@example.com',
        'role' => 'moderator',
        'permissions' => ['read', 'write', 'moderate_posts']
    ],
    'user' => [
        'id' => 3,
        'name' => 'Regular User',
        'email' => 'user@example.com',
        'role' => 'user',
        'permissions' => ['read', 'write']
    ]
];

// Simulate current logged-in user (change this to test different roles)
$current_user = $users['user']; // Change to 'admin', 'moderator', or 'user'

// Store user in session for demonstration
$_SESSION['user'] = $current_user;

echo "<h2>Step 1: Basic Authorization Understanding</h2>";

echo "<h3>🔐 Authentication vs Authorization</h3>";
echo "<p><strong>Authentication:</strong> 'Who are you?' - Verifies user identity (login)</p>";
echo "<p><strong>Authorization:</strong> 'What can you do?' - Checks user permissions (access control)</p>";

echo "<h3>👤 Current User Information:</h3>";
echo "<p><strong>Name:</strong> " . htmlspecialchars($current_user['name']) . "</p>";
echo "<p><strong>Email:</strong> " . htmlspecialchars($current_user['email']) . "</p>";
echo "<p><strong>Role:</strong> <span style='color: blue; font-weight: bold;'>" . htmlspecialchars($current_user['role']) . "</span></p>";
echo "<p><strong>Permissions:</strong> " . implode(', ', $current_user['permissions']) . "</p>";

// Basic authorization functions
function hasRole($user, $role) {
    return $user['role'] === $role;
}

function hasPermission($user, $permission) {
    return in_array($permission, $user['permissions']);
}

function isAdmin($user) {
    return hasRole($user, 'admin');
}

function canManageUsers($user) {
    return hasPermission($user, 'manage_users');
}

function canDeletePosts($user) {
    return hasPermission($user, 'delete');
}

// Test authorization checks
echo "<h3>🔍 Authorization Tests:</h3>";

$tests = [
    'Is Admin?' => isAdmin($current_user),
    'Is Moderator?' => hasRole($current_user, 'moderator'),
    'Is Regular User?' => hasRole($current_user, 'user'),
    'Can Manage Users?' => canManageUsers($current_user),
    'Can Delete Posts?' => canDeletePosts($current_user),
    'Can Read?' => hasPermission($current_user, 'read'),
    'Can Write?' => hasPermission($current_user, 'write'),
    'Can Moderate Posts?' => hasPermission($current_user, 'moderate_posts')
];

foreach ($tests as $test => $result) {
    $color = $result ? 'green' : 'red';
    $icon = $result ? '✅' : '❌';
    echo "<p><strong>$test:</strong> <span style='color: $color;'>$icon " . ($result ? 'Yes' : 'No') . "</span></p>";
}

// Simulate protected content
echo "<h3>📄 Protected Content Based on Role:</h3>";

if (isAdmin($current_user)) {
    echo "<div style='background: #e6ffe6; padding: 10px; border: 2px solid green; margin: 10px 0;'>";
    echo "<h4>🔧 Admin Panel</h4>";
    echo "<p>Welcome to the admin panel! You can:</p>";
    echo "<ul>";
    echo "<li>Manage all users</li>";
    echo "<li>Delete any posts</li>";
    echo "<li>Access system settings</li>";
    echo "<li>View analytics</li>";
    echo "</ul>";
    echo "</div>";
}

if (hasRole($current_user, 'moderator')) {
    echo "<div style='background: #fff3e6; padding: 10px; border: 2px solid orange; margin: 10px 0;'>";
    echo "<h4>🛡️ Moderator Tools</h4>";
    echo "<p>Moderator dashboard available! You can:</p>";
    echo "<ul>";
    echo "<li>Moderate posts</li>";
    echo "<li>Flag inappropriate content</li>";
    echo "<li>Manage comments</li>";
    echo "</ul>";
    echo "</div>";
}

if (hasRole($current_user, 'user')) {
    echo "<div style='background: #e6f3ff; padding: 10px; border: 2px solid blue; margin: 10px 0;'>";
    echo "<h4>👤 User Dashboard</h4>";
    echo "<p>Welcome to your dashboard! You can:</p>";
    echo "<ul>";
    echo "<li>Create posts</li>";
    echo "<li>Edit your own posts</li>";
    echo "<li>View public content</li>";
    echo "</ul>";
    echo "</div>";
}

// Simulate navigation menu based on permissions
echo "<h3>🧭 Navigation Menu (Based on Permissions):</h3>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";

echo "<a href='#' style='margin-right: 15px; color: #007bff;'>🏠 Home</a>";
echo "<a href='#' style='margin-right: 15px; color: #007bff;'>📝 Posts</a>";

if (hasPermission($current_user, 'write')) {
    echo "<a href='#' style='margin-right: 15px; color: #28a745;'>✏️ Create Post</a>";
}

if (hasPermission($current_user, 'moderate_posts')) {
    echo "<a href='#' style='margin-right: 15px; color: #ffc107;'>🛡️ Moderate</a>";
}

if (hasPermission($current_user, 'manage_users')) {
    echo "<a href='#' style='margin-right: 15px; color: #dc3545;'>👥 Manage Users</a>";
}

if (isAdmin($current_user)) {
    echo "<a href='#' style='margin-right: 15px; color: #6f42c1;'>⚙️ Admin Panel</a>";
}

echo "</div>";
?>

<h3>How Authorization Works:</h3>
<ul class="list-disc pl-6">
    <li>
        <strong>PHP:</strong> Check user role/permissions before allowing access to features.
        <br>
        <span class="text-gray-700">In MERN: Use middleware functions to check user permissions before allowing access to routes.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">hasRole($user, 'admin')</span> checks if user has specific role.
        <br>
        <span class="text-gray-700">In MERN: <span class="font-mono">req.user.role === 'admin'</span> or middleware functions.</span>
    </li>
    <li>
        <strong>PHP:</strong> <span class="font-mono">hasPermission($user, 'delete')</span> checks specific permissions.
        <br>
        <span class="text-gray-700">In MERN: Check <span class="font-mono">req.user.permissions.includes('delete')</span>.</span>
    </li>
    <li>
        <strong>Conditional Content:</strong> Show/hide UI elements based on user permissions.
        <br>
        <span class="text-gray-700">Both PHP and MERN use conditional rendering based on user roles/permissions.</span>
    </li>
    <li>
        <strong>Route Protection:</strong> Prevent unauthorized access to protected pages/features.
        <br>
        <span class="text-gray-700">Use middleware or guard functions to protect routes in both PHP and MERN.</span>
    </li>
</ul>

<h3>Key Authorization Concepts:</h3>
<ul>
    <li><strong>Role-Based Access Control (RBAC)</strong> - Assign permissions based on user roles</li>
    <li><strong>Permission-Based Access Control</strong> - Check specific permissions for actions</li>
    <li><strong>Resource-Level Authorization</strong> - Check if user owns the resource they're trying to access</li>
    <li><strong>Route Protection</strong> - Prevent unauthorized access to pages/features</li>
    <li><strong>UI Authorization</strong> - Show/hide elements based on user permissions</li>
</ul>

<h3>PHP vs MERN Authorization:</h3>
<table border="1" style="border-collapse: collapse; width: 100%; margin: 10px 0;">
    <tr>
        <th style="padding: 8px; background: #f0f0f0;">Concept</th>
        <th style="padding: 8px; background: #f0f0f0;">PHP</th>
        <th style="padding: 8px; background: #f0f0f0;">MERN/Express.js</th>
    </tr>
    <tr>
        <td style="padding: 8px;">Check Role</td>
        <td style="padding: 8px;"><code>hasRole($user, 'admin')</code></td>
        <td style="padding: 8px;"><code>req.user.role === 'admin'</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Check Permission</td>
        <td style="padding: 8px;"><code>hasPermission($user, 'delete')</code></td>
        <td style="padding: 8px;"><code>req.user.permissions.includes('delete')</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Route Protection</td>
        <td style="padding: 8px;"><code>if (!isAdmin($user)) { redirect('login.php'); }</code></td>
        <td style="padding: 8px;"><code>app.use('/admin', requireAuth, requireAdmin);</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Conditional UI</td>
        <td style="padding: 8px;"><code>&lt;?php if (isAdmin($user)): ?&gt;</code></td>
        <td style="padding: 8px;"><code>{user.role === 'admin' && &lt;AdminPanel /&gt;}</code></td>
    </tr>
    <tr>
        <td style="padding: 8px;">Middleware</td>
        <td style="padding: 8px;">Include files or functions</td>
        <td style="padding: 8px;"><code>app.use(requireAuth)</code></td>
    </tr>
</table>

<h3>Authorization Best Practices:</h3>
<ul>
    <li><strong>Always check permissions server-side</strong> - Client-side checks can be bypassed</li>
    <li><strong>Use principle of least privilege</strong> - Give users minimum permissions needed</li>
    <li><strong>Implement role hierarchy</strong> - Admin > Moderator > User</li>
    <li><strong>Check resource ownership</strong> - Users should only access their own resources</li>
    <li><strong>Log authorization attempts</strong> - Track who tries to access what</li>
    <li><strong>Use descriptive permission names</strong> - 'delete_posts' vs just 'delete'</li>
</ul>

<h3>Common Authorization Patterns:</h3>
<ul>
    <li><strong>Role-Based:</strong> Check user role (admin, moderator, user)</li>
    <li><strong>Permission-Based:</strong> Check specific permissions (read, write, delete)</li>
    <li><strong>Resource-Based:</strong> Check if user owns the resource</li>
    <li><strong>Time-Based:</strong> Check if user has permission at current time</li>
    <li><strong>Location-Based:</strong> Check user's location for access</li>
</ul>

<p style="margin-top: 20px;">
    <strong>Test different roles:</strong> Change the <code>$current_user = $users['user'];</code> line to <code>'admin'</code> or <code>'moderator'</code> to see how authorization changes!
</p>

<p style="margin-top: 20px;">
    <a href="step2_role_based_access.php" style="color: #007bff; text-decoration: none; font-weight: bold;">→ Next: Step 2 - Role-Based Access Control</a>
</p> 