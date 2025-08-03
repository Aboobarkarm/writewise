<?php
// Load configuration first
require_once 'config.php';
// Include session check to ensure user is authenticated
require_once 'session_check.php';
// Include resource authorization functions
require_once 'resource_auth_functions.php';

$pdo = require 'db.php';
$currentUser = getCurrentUser();
$uploadsDir = 'uploads/';

$errors = [
  'title' => '',
  'content' => '',
  'image' => ''
];
$title = '';
$content = '';
$imagePath = '';

const MAX_TITLE_LENGTH = 200;
const MAX_CONTENT_LENGTH = 1000;

function handleUpdatePost($pdo, $uploadsDir, &$errors, &$title, &$content, &$imagePath, $post) {
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_SANITIZE_NUMBER_INT);
    $title = trim(filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS));
    $content = trim(filter_input(INPUT_POST, "content", FILTER_SANITIZE_SPECIAL_CHARS));

    // Validate title
    if (!$title) {
      $errors['title'] = 'Title is required.';
    } elseif (mb_strlen($title) > MAX_TITLE_LENGTH) {
      $errors['title'] = 'Title must be at most ' . MAX_TITLE_LENGTH . ' characters.';
    }

    // Validate content
    if (!$content) {
      $errors['content'] = 'Content is required.';
    } elseif (mb_strlen($content) > MAX_CONTENT_LENGTH) {
      $errors['content'] = 'Content must be at most ' . MAX_CONTENT_LENGTH . ' characters.';
    }

    // Get current image path
    $imagePath = $post['image'];

    // Handle image upload if provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
      if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($uploadsDir)) {
          mkdir($uploadsDir, 0777, true);
        }
        // Delete old image if exists
        if ($imagePath && file_exists($imagePath)) {
          unlink($imagePath);
        }
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $imagePath = $uploadsDir . $imageName;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
          $errors['image'] = 'Failed to upload image.';
        }
      } else {
        $errors['image'] = 'Error uploading image.';
      }
    }

    // If no errors, update post
    if (empty($errors['title']) && empty($errors['content']) && empty($errors['image'])) {
      $stmt = $pdo->prepare("UPDATE posts SET title = :title, content = :content, image = :image WHERE id = :id");
      $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':image' => $imagePath,
        ':id' => $id
      ]);
      
      // Set success message
      $_SESSION['success_message'] = "Post updated successfully!";
      header("location: dashboard.php");
      exit;
    }
  }
}

// Get post data for editing
$post = null;
if (isset($_GET['id'])) {
  $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
  $stmt->execute([':id' => $_GET['id']]);
  $post = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$post) {
  $_SESSION['error_message'] = "Post not found!";
  header("Location: dashboard.php");
  exit();
}

// Check if user can edit this post
requireEditPermission($pdo, $currentUser['id'], $post['id']);

$title = $post['title'];
$content = $post['content'];
$imagePath = $post['image'];

handleUpdatePost($pdo, $uploadsDir, $errors, $title, $content, $imagePath, $post);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Update Post - Writewise</title>
  <style>
    body {
      margin: 0;
      font-family: system-ui, sans-serif;
      background-color: #000;
      color: #fff;
      padding: 0;
      overflow-x: hidden;
    }

    .main-content {
      padding: 2rem;
      min-height: calc(100vh - 60px - 300px);
    }

    .create-container {
      max-width: 800px;
      margin: 0 auto;
    }

    .header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .header h1 {
      color: #00bfff;
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }

    .form-container {
      background-color: #1a1a1a;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.1);
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #00bfff;
      font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #333;
      border-radius: 6px;
      background-color: #111;
      color: #fff;
      font-size: 1rem;
      box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #ffffff;
      box-shadow: 0 0 5px rgba(0, 191, 255, 0.3);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 120px;
    }

    .image-upload-container {
      border: 2px dashed #333;
      border-radius: 8px;
      padding: 2rem;
      text-align: center;
      transition: border-color 0.3s ease;
      cursor: pointer;
    }

    .image-upload-container:hover {
      border-color: #ffffff;
    }

    .image-upload-container.dragover {
      border-color: #ffffff;
      background-color: rgba(0, 191, 255, 0.1);
    }

    .image-preview {
      max-width: 100%;
      max-height: 300px;
      margin-top: 1rem;
      border-radius: 8px;
      display: none;
    }

    .file-input {
      display: none;
    }

    .upload-icon {
      font-size: 3rem;
      color: #00bfff;
      margin-bottom: 1rem;
    }

    .upload-text {
      color: #ccc;
      margin-bottom: 0.5rem;
    }

    .upload-hint {
      color: #666;
      font-size: 0.9rem;
    }

    .button-group {
      display: flex;
      gap: 1rem;
      justify-content: flex-end;
      margin-top: 2rem;
    }

    .btn {
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      text-align: center;
      transition: background-color 0.3s ease;
    }

    .btn-primary {
      background-color: #00bfff;
      color: #000;
    }

    .btn-primary:hover {
      background-color: #009acd;
    }

    .btn-secondary {
      background-color: #333;
      color: #fff;
    }

    .btn-secondary:hover {
      background-color: #444;
    }

    .character-count {
      color: #666;
      font-size: 0.9rem;
      text-align: right;
      margin-top: 0.25rem;
    }

    .input-error {
      border-color: #ff4d4f !important;
    }

    .error-message {
      color: #ff4d4f;
      font-size: 0.95rem;
      margin-top: 0.25rem;
    }

    @media (max-width: 600px) {
      .main-content {
        padding: 1rem;
      }
      .form-container {
        padding: 1.5rem;
      }
      .button-group {
        flex-direction: column;
      }
      .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

  <div class="main-content">
    <div class="create-container">
      <div class="header">
        <h1>Update Post</h1>
        <p>Edit your post and update the details below</p>
      </div>

      <div class="form-container">
        <form id="updatePostForm" method="POST" enctype="multipart/form-data" autocomplete="off">
          <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id']); ?>" />
          <div class="form-group">
            <label for="title">Post Title *</label>
            <input 
              type="text" 
              id="title" 
              name="title" 
              maxlength="<?php echo MAX_TITLE_LENGTH; ?>"
              placeholder="Enter your post title..."
              value="<?php echo htmlspecialchars($title); ?>"
              <?php if ($errors['title']): ?>class="input-error"<?php endif; ?>
              aria-label="Post Title"
            >
            <?php if ($errors['title']): ?>
              <div class="error-message"><?php echo $errors['title']; ?></div>
            <?php endif; ?>
            <div class="character-count">
              <span id="titleCount"><?php echo mb_strlen($title); ?></span>/<?php echo MAX_TITLE_LENGTH; ?> characters
            </div>
          </div>

          <div class="form-group">
            <label for="content">Post Content *</label>
            <textarea 
              id="content" 
              name="content" 
              maxlength="<?php echo MAX_CONTENT_LENGTH; ?>"
              placeholder="Write your post content here..."
              rows="10"
              <?php if ($errors['content']): ?>class="input-error"<?php endif; ?>
              aria-label="Post Content"
            ><?php echo htmlspecialchars($content); ?></textarea>
            <?php if ($errors['content']): ?>
              <div class="error-message"><?php echo $errors['content']; ?></div>
            <?php endif; ?>
            <div class="character-count">
              <span id="contentCount"><?php echo mb_strlen($content); ?></span>/<?php echo MAX_CONTENT_LENGTH; ?> characters
            </div>
          </div>

          <div class="form-group">
            <label for="image">Featured Image:</label>
            <input 
              type="file" 
              name="image" 
              id="image" 
              accept="image/*"
              aria-label="Featured Image"
            >
            <?php if ($imagePath): ?>
              <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Current featured image" class="image-preview" style="display:block; margin-top:1rem; max-height:180px; border-radius:8px;" />
            <?php endif; ?>
            <?php if ($errors['image']): ?>
              <div class="error-message"><?php echo $errors['image']; ?></div>
            <?php endif; ?>
          </div>
          <div class="button-group">
            <button type="reset" class="btn btn-secondary" onclick="window.location.href='dashboard.php'">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Post</button>
          </div>
        </form>
      </div>
    </div>
  </div>
 <?php include 'footer.php'; ?>
 <script>
    // Character count for title and content
    const titleInput = document.getElementById('title');
    const contentInput = document.getElementById('content');
    const titleCount = document.getElementById('titleCount');
    const contentCount = document.getElementById('contentCount');

    if (titleInput && titleCount) {
      titleInput.addEventListener('input', () => {
        titleCount.textContent = titleInput.value.length;
      });
    }
    if (contentInput && contentCount) {
      contentInput.addEventListener('input', () => {
        contentCount.textContent = contentInput.value.length;
      });
    }
  </script>
</body>
</html>
