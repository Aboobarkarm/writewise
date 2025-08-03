<?php
/**
 * Resource-Level Authorization Functions for Writewise
 * Ensures users can only edit/delete their own posts
 */

// Load configuration first
require_once 'config.php';

/**
 * Check if user can edit a post
 * @param PDO $pdo Database connection
 * @param int $userId Current user ID
 * @param int $postId Post ID to check
 * @return bool True if user can edit the post
 */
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

/**
 * Check if user can delete a post
 * @param PDO $pdo Database connection
 * @param int $userId Current user ID
 * @param int $postId Post ID to check
 * @return bool True if user can delete the post
 */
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

/**
 * Require user to be able to edit a post
 * @param PDO $pdo Database connection
 * @param int $userId Current user ID
 * @param int $postId Post ID to check
 * @return bool True if user can edit, false and redirects if not
 */
function requireEditPermission($pdo, $userId, $postId) {
    if (!canEditPost($pdo, $userId, $postId)) {
        // Set error message in session
        $_SESSION['error_message'] = "You can only edit your own posts!";
        header("Location: dashboard.php");
        exit();
    }
    return true;
}

/**
 * Require user to be able to delete a post
 * @param PDO $pdo Database connection
 * @param int $userId Current user ID
 * @param int $postId Post ID to check
 * @return bool True if user can delete, false and redirects if not
 */
function requireDeletePermission($pdo, $userId, $postId) {
    if (!canDeletePost($pdo, $userId, $postId)) {
        // Set error message in session
        $_SESSION['error_message'] = "You can only delete your own posts!";
        header("Location: dashboard.php");
        exit();
    }
    return true;
}

/**
 * Display error message if set in session
 * @return void
 */
function displayErrorMessage() {
    if (isset($_SESSION['error_message'])) {
        echo '<div style="background: #ffe6e6; color: #d32f2f; padding: 15px; border-radius: 8px; margin: 10px 0; border: 1px solid #ffcdd2;">';
        echo '<strong>Access Denied:</strong> ' . htmlspecialchars($_SESSION['error_message']);
        echo '</div>';
        unset($_SESSION['error_message']); // Clear the message after displaying
    }
}

/**
 * Display success message if set in session
 * @return void
 */
function displaySuccessMessage() {
    if (isset($_SESSION['success_message'])) {
        echo '<div style="background: #e6ffe6; color: #2e7d32; padding: 15px; border-radius: 8px; margin: 10px 0; border: 1px solid #c8e6c9;">';
        echo '<strong>Success:</strong> ' . htmlspecialchars($_SESSION['success_message']);
        echo '</div>';
        unset($_SESSION['success_message']); // Clear the message after displaying
    }
}
?> 