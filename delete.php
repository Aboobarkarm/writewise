<?php
// Load configuration first
require_once 'config.php';
// Include session check to ensure user is authenticated
require_once 'session_check.php';
// Include resource authorization functions
require_once 'resource_auth_functions.php';

$pdo = require 'db.php';
$currentUser = getCurrentUser();

if (isset($_GET['id'])) {
    $postId = $_GET['id'];

    // Check if user can delete this post
    requireDeletePermission($pdo, $currentUser['id'], $postId);

    // Fetch the post's image name before deleting
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = :id");
    $stmt->execute([':id' => $postId]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    // If there is an image, delete it from the server
    if ($post && $post['image']) {
        $imagePath = $post['image']; 
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Now delete the post from the database
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = :id");
    $stmt->execute([':id' => $postId]);
    
    // Set success message
    $_SESSION['success_message'] = "Post deleted successfully!";
    header("location: dashboard.php");
    exit;
}

?>