# 🛡️ PHP Authorization Learning Guide

## 📚 **Learning Path: From Basics to Complete Authorization System**

This guide will help you understand authorization step by step, with **MERN stack comparisons** to help you relate PHP concepts to what you already know. Start with Step 1 and work your way up!

---

## **Step 1: Basic Authorization Concepts** (`step1_basic_authorization.php`)
**What you'll learn:**
- Difference between Authentication and Authorization
- How roles and permissions work
- Basic authorization checks
- Conditional content based on permissions
- UI authorization patterns

**Key Concepts:**
```php
// Authentication: "Who are you?"
if (isset($_SESSION['user_id'])) {
    // User is logged in
}

// Authorization: "What can you do?"
if (hasPermission($user, 'delete')) {
    // User can delete
}
```

**MERN Comparison:**
- PHP: Check user roles/permissions before allowing actions
- MERN: Use middleware to check permissions before route access
- Both use conditional rendering based on user permissions

**Try it:** Visit `step1_basic_authorization.php` and test different user roles!

---

## **Step 2: Role-Based Access Control (RBAC)** (`step2_role_based_access.php`)
**What you'll learn:**
- Database design for roles and permissions
- Creating authorization tables
- Setting up role-permission mappings
- Authorization functions
- Testing the RBAC system

**Key Concepts:**
```php
// Database tables: users, permissions, role_permissions
// Authorization functions
function hasPermission($pdo, $userId, $permission) {
    // Check if user has specific permission
}

function isAdmin($pdo, $userId) {
    // Check if user is admin
}
```

**MERN Comparison:**
- PHP: Three tables (users, permissions, role_permissions)
- MERN: User schema with role field, separate permission system
- Both implement flexible permission management

**Try it:** Visit `step2_role_based_access.php` to set up the database and test the system!

---

## **Step 3: Permission Checking and Route Protection** (`step3_permission_checking.php`)
**What you'll learn:**
- Creating middleware functions
- Protecting routes and pages
- Resource-level authorization
- Testing different permission scenarios
- Graceful error handling

**Key Concepts:**
```php
// Middleware functions
function requirePermission($pdo, $userId, $permission) {
    if (!hasPermission($pdo, $userId, $permission)) {
        // Show access denied message
        return false;
    }
    return true;
}

// Resource-level authorization
function canEditPost($pdo, $userId, $postId) {
    // Check ownership or admin permissions
}
```

**MERN Comparison:**
- PHP: Include functions at top of pages
- MERN: Express middleware functions
- Both check permissions before allowing access

**Try it:** Visit `step3_permission_checking.php` to test route protection and resource authorization!

---

## 🔍 **Understanding Authorization vs Authentication**

### **Authentication (Who are you?)**
- Verifies user identity
- Login/logout process
- Session management
- Password verification

### **Authorization (What can you do?)**
- Checks user permissions
- Controls access to features
- Manages user roles
- Protects resources

---

## 🧠 **How Authorization Works**

### **1. User Roles**
- **Admin**: Full system access
- **Moderator**: Content moderation
- **User**: Basic functionality

### **2. Permission System**
- **Granular permissions**: read, write, delete, manage_users
- **Role-based mapping**: Each role has specific permissions
- **Flexible system**: Easy to add new permissions

### **3. Authorization Checks**
- **Route protection**: Check permissions before page access
- **Resource ownership**: Users can only access their own resources
- **UI authorization**: Show/hide elements based on permissions

---

## 🚀 **Authorization Implementation Steps**

### **Step 1: Database Setup**
```sql
-- Add role to users table
ALTER TABLE users ADD COLUMN role ENUM('admin', 'moderator', 'user') DEFAULT 'user';

-- Create permissions table
CREATE TABLE permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
);

-- Create role-permissions mapping
CREATE TABLE role_permissions (
    role VARCHAR(20) NOT NULL,
    permission_id INT NOT NULL,
    PRIMARY KEY (role, permission_id)
);
```

### **Step 2: Authorization Functions**
```php
function hasPermission($pdo, $userId, $permission) {
    // Check if user has specific permission
}

function requirePermission($pdo, $userId, $permission) {
    // Middleware function for route protection
}

function canEditPost($pdo, $userId, $postId) {
    // Resource-level authorization
}
```

### **Step 3: Route Protection**
```php
// At the top of protected pages
if (!requirePermission($pdo, $currentUserId, 'access_admin')) {
    exit(); // Stop execution if no permission
}
```

### **Step 4: UI Authorization**
```php
<?php if (hasPermission($pdo, $currentUserId, 'delete')): ?>
    <button>Delete Post</button>
<?php endif; ?>
```

---

## 💡 **Authorization Best Practices**

### **1. Security First**
- **Always check server-side**: Client-side checks can be bypassed
- **Use least privilege**: Give minimum permissions needed
- **Log access attempts**: Track who tries to access what

### **2. User Experience**
- **Clear error messages**: Tell users what permission they need
- **Graceful degradation**: Hide features user can't access
- **Consistent behavior**: Same authorization rules everywhere

### **3. Performance**
- **Cache permissions**: Store in session to avoid database queries
- **Efficient queries**: Use proper indexes and joins
- **Minimize checks**: Don't check permissions unnecessarily

### **4. Maintainability**
- **Centralized functions**: Keep authorization logic in one place
- **Descriptive names**: Use clear permission names
- **Documentation**: Document your authorization system

---

## 🔧 **Common Authorization Patterns**

### **1. Role-Based Access Control (RBAC)**
```php
if (hasRole($user, 'admin')) {
    // Admin can do everything
}
```

### **2. Permission-Based Access Control**
```php
if (hasPermission($user, 'delete_posts')) {
    // User can delete posts
}
```

### **3. Resource Ownership**
```php
if (canEditPost($user, $postId)) {
    // User owns post or has admin permissions
}
```

### **4. Hierarchical Permissions**
```php
// Admin > Moderator > User
if ($userRole === 'admin' || $userRole === 'moderator') {
    // Both admin and moderator can moderate
}
```

---

## 📊 **PHP vs MERN Authorization Comparison**

| Concept | PHP | MERN/Express.js |
|---------|-----|-----------------|
| **User Roles** | `users.role` column | `user.role` field |
| **Permissions** | `permissions` table | Permission arrays/enums |
| **Role Mapping** | `role_permissions` table | Role schemas with permissions |
| **Middleware** | Include functions | `app.use(middleware)` |
| **Route Protection** | `requirePermission()` | `checkPermission()` middleware |
| **Resource Checks** | `canEditPost()` functions | `canEditPost()` methods |
| **UI Authorization** | `<?php if (hasPermission()): ?>` | `{user.hasPermission() && <Component />}` |

---

## 🎯 **Testing Your Authorization System**

### **1. Test Different Roles**
- Create test users with different roles
- Verify each role has correct permissions
- Test role hierarchy (admin > moderator > user)

### **2. Test Route Protection**
- Try accessing protected pages without permission
- Verify proper error messages
- Test redirects to login page

### **3. Test Resource Authorization**
- Try editing posts you don't own
- Test admin access to all resources
- Verify ownership checks work correctly

### **4. Test Edge Cases**
- What happens with invalid user IDs?
- Test with missing permissions
- Verify error handling

---

## 🔮 **Advanced Authorization Features**

### **1. Permission Caching**
```php
// Store permissions in session
$_SESSION['user_permissions'] = getUserPermissions($pdo, $userId);
```

### **2. Dynamic Permissions**
```php
// Permissions based on user state
if ($user['is_premium'] && hasPermission($user, 'premium_features')) {
    // Allow premium features
}
```

### **3. Time-Based Permissions**
```php
// Permissions that expire
if (hasPermission($user, 'temporary_access') && !isExpired($user['access_until'])) {
    // Allow temporary access
}
```

### **4. Admin Interface**
- Manage user roles and permissions
- View permission audit logs
- Configure role hierarchies

---

## 📖 **Next Steps**

1. **Complete all 3 steps** - Understand each authorization concept
2. **Test the authorization system** - Try different roles and permissions
3. **Integrate with your app** - Add authorization to your existing pages
4. **Create admin interface** - Build tools to manage roles and permissions
5. **Add advanced features** - Implement caching, logging, and audit trails

---

## 🎯 **Remember**

- **Authorization ≠ Authentication** - They work together but serve different purposes
- **Security First** - Always check permissions server-side
- **User Experience** - Make authorization seamless and intuitive
- **Maintainability** - Keep authorization logic organized and documented
- **Test Thoroughly** - Verify all permission scenarios work correctly

**Take your time, test everything, and build a robust authorization system!** 🚀 