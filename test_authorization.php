<?php
/**
 * Test Resource-Level Authorization in Writewise
 * This file helps verify that the authorization system is working correctly
 */

// Load configuration first
require_once 'config.php';
// Include session check to ensure user is authenticated
require_once 'session_check.php';
// Include resource authorization functions
require_once 'resource_auth_functions.php';

$pdo = require 'db.php';
$currentUser = getCurrentUser();

echo "<h2>🔐 Testing Resource-Level Authorization in Writewise</h2>";
echo "<p style='color: green;'>✅ Database connected successfully!</p>";

// Get current user info
echo "<div style='background: #e6f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h4>👤 Current User: " . htmlspecialchars($currentUser['name']) . "</h4>";
echo "<p><strong>User ID:</strong> " . $currentUser['id'] . "</p>";
echo "<p><strong>Email:</strong> " . htmlspecialchars($currentUser['email']) . "</p>";
echo "</div>";

// Get all posts and test authorization
$stmt = $pdo->query("SELECT id, title, user_id FROM posts ORDER BY id");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>📝 Testing Post Authorization:</h3>";

if (empty($posts)) {
    echo "<p style='color: orange;'>⚠️ No posts found in database. Create some posts first!</p>";
} else {
    foreach ($posts as $post) {
        echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
        echo "<h5>📄 " . htmlspecialchars($post['title']) . "</h5>";
        echo "<p><strong>Post ID:</strong> " . $post['id'] . "</p>";
        echo "<p><strong>Owner ID:</strong> " . $post['user_id'] . "</p>";
        
        $canEdit = canEditPost($pdo, $currentUser['id'], $post['id']);
        $canDelete = canDeletePost($pdo, $currentUser['id'], $post['id']);
        
        // Visual indicators
        if ($post['user_id'] == $currentUser['id']) {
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
        
        // Test links
        echo "<div style='margin-top: 10px;'>";
        if ($canEdit) {
            echo "<a href='update.php?id=" . $post['id'] . "' style='color: #007bff; margin-right: 10px;'>Test Edit</a>";
        } else {
            echo "<span style='color: #6c757d; margin-right: 10px;'>Cannot Edit</span>";
        }
        if ($canDelete) {
            echo "<a href='delete.php?id=" . $post['id'] . "' style='color: #dc3545;' onclick='return confirm(\"Test delete - are you sure?\")'>Test Delete</a>";
        } else {
            echo "<span style='color: #6c757d;'>Cannot Delete</span>";
        }
        echo "</div>";
        echo "</div>";
    }
}

// Test authorization functions directly
echo "<h3>🧪 Testing Authorization Functions:</h3>";

echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h4>🔍 Function Tests:</h4>";

// Test with invalid post ID
$invalidPostId = 99999;
echo "<p><strong>Invalid Post ID ($invalidPostId):</strong> ";
echo "canEditPost: " . (canEditPost($pdo, $currentUser['id'], $invalidPostId) ? "✅ True" : "❌ False") . " | ";
echo "canDeletePost: " . (canDeletePost($pdo, $currentUser['id'], $invalidPostId) ? "✅ True" : "❌ False");
echo "</p>";

// Test with current user's posts
$userPosts = array_filter($posts, function($post) use ($currentUser) {
    return $post['user_id'] == $currentUser['id'];
});

if (!empty($userPosts)) {
    $firstUserPost = array_values($userPosts)[0];
    echo "<p><strong>Your Post (ID: {$firstUserPost['id']}):</strong> ";
    echo "canEditPost: " . (canEditPost($pdo, $currentUser['id'], $firstUserPost['id']) ? "✅ True" : "❌ False") . " | ";
    echo "canDeletePost: " . (canDeletePost($pdo, $currentUser['id'], $firstUserPost['id']) ? "✅ True" : "❌ False");
    echo "</p>";
}

// Test with other user's posts
$otherPosts = array_filter($posts, function($post) use ($currentUser) {
    return $post['user_id'] != $currentUser['id'];
});

if (!empty($otherPosts)) {
    $firstOtherPost = array_values($otherPosts)[0];
    echo "<p><strong>Other User's Post (ID: {$firstOtherPost['id']}):</strong> ";
    echo "canEditPost: " . (canEditPost($pdo, $currentUser['id'], $firstOtherPost['id']) ? "✅ True" : "❌ False") . " | ";
    echo "canDeletePost: " . (canDeletePost($pdo, $currentUser['id'], $firstOtherPost['id']) ? "✅ True" : "❌ False");
    echo "</p>";
}

echo "</div>";

// Show database structure
echo "<h3>🗄️ Database Structure Check:</h3>";

echo "<div style='background: #e6f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h4>📋 Posts Table Structure:</h4>";

try {
    $stmt = $pdo->query("DESCRIBE posts");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th style='border: 1px solid #ddd; padding: 8px;'>Column</th>";
    echo "<th style='border: 1px solid #ddd; padding: 8px;'>Type</th>";
    echo "<th style='border: 1px solid #ddd; padding: 8px;'>Null</th>";
    echo "<th style='border: 1px solid #ddd; padding: 8px;'>Key</th>";
    echo "<th style='border: 1px solid #ddd; padding: 8px;'>Default</th>";
    echo "</tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($column['Field']) . "</td>";
        echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($column['Type']) . "</td>";
        echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($column['Null']) . "</td>";
        echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($column['Key']) . "</td>";
        echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($column['Default']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check if user_id column exists
    $hasUserId = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'user_id') {
            $hasUserId = true;
            break;
        }
    }
    
    if ($hasUserId) {
        echo "<p style='color: green;'>✅ user_id column exists in posts table</p>";
    } else {
        echo "<p style='color: red;'>❌ user_id column missing from posts table</p>";
        echo "<p>You need to add the user_id column to your posts table:</p>";
        echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 4px;'>";
        echo "ALTER TABLE posts ADD COLUMN user_id INT NOT NULL DEFAULT 1;";
        echo "</pre>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error checking table structure: " . $e->getMessage() . "</p>";
}

echo "</div>";

// Summary
echo "<h3>🎯 Authorization System Summary:</h3>";

echo "<div style='background: #e6ffe6; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h4>✅ What's Working:</h4>";
echo "<ul>";
echo "<li><strong>Resource-level authorization functions</strong> - canEditPost() and canDeletePost()</li>";
echo "<li><strong>Dashboard integration</strong> - Only shows edit/delete buttons for owned posts</li>";
echo "<li><strong>Update page protection</strong> - requireEditPermission() prevents unauthorized editing</li>";
echo "<li><strong>Delete page protection</strong> - requireDeletePermission() prevents unauthorized deletion</li>";
echo "<li><strong>User-friendly error messages</strong> - Clear feedback when access is denied</li>";
echo "<li><strong>Success messages</strong> - Confirmation when actions are completed</li>";
echo "</ul>";
echo "</div>";

echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h4>🔧 How to Test:</h4>";
echo "<ol>";
echo "<li><strong>Create posts</strong> - Use different users to create posts</li>";
echo "<li><strong>Test dashboard</strong> - Check that only owned posts show edit/delete buttons</li>";
echo "<li><strong>Test direct access</strong> - Try accessing update.php?id=X for posts you don't own</li>";
echo "<li><strong>Test deletion</strong> - Try deleting posts you don't own</li>";
echo "<li><strong>Verify messages</strong> - Check that error and success messages appear correctly</li>";
echo "</ol>";
echo "</div>";

echo "<p style='margin-top: 20px;'>";
echo "<a href='dashboard.php' style='color: #007bff; text-decoration: none; font-weight: bold;'>← Back to Dashboard</a>";
echo "</p>";
?> 