<?php

$pdo = require 'db.php';

$post = null;
if ($pdo && isset($_GET['id']) && ctype_digit($_GET['id'])) {
  $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
  $stmt->execute(['id' => $_GET['id']]);
  $post = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?php echo $post ? htmlspecialchars($post['title']) . ' - Writewise' : 'Post Not Found - Writewise'; ?>
  </title>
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

    .post-container {
      max-width: 800px;
      margin: 0 auto;
      background-color: #1a1a1a;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.1);
      position: relative;
    }

    .post-title {
      color: #00bfff;
      font-size: 2rem;
      margin-bottom: 1rem;
    }

    .post-featured-image {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 2rem;
      background-color: #333;
    }

    .post-featured-image-placeholder {
      width: 100%;
      height: 300px;
      background-color: #333;
      border-radius: 10px;
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-size: 1rem;
    }

    .post-meta {
      font-size: 0.9rem;
      color: #aaa;
      margin-bottom: 2rem;
    }

    .post-content {
      line-height: 1.7;
      color: #ddd;
    }

    .menu-toggle {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: none;
      border: none;
      font-size: 1.5rem;
      color: #00bfff;
      cursor: pointer;
    }

    .menu-dialog {
      position: absolute;
      top: 3rem;
      right: 1rem;
      background-color: #111;
      border: 1px solid #333;
      border-radius: 8px;
      display: none;
      flex-direction: column;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.2);
      z-index: 100;
    }

    .menu-dialog a {
      padding: 0.75rem 1rem;
      text-decoration: none;
      color: #00bfff;
      font-weight: bold;
    }

    .menu-dialog a:hover {
      background-color: #222;
    }

    @media (max-width: 600px) {
      .main-content {
        padding: 1rem;
      }

      .post-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>
  
  <div class="main-content">
    <div class="post-container">
      <?php if ($post): ?>
        <button class="menu-toggle" onclick="toggleMenu()" aria-label="Post options">&#8942;</button>
        <div class="menu-dialog" id="postMenu">
          <a href="update.php?id=<?php echo $post['id']; ?>">Edit</a>
          <a href="delete.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
        </div>

        <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta">
          <?php
            $author = !empty($post['author']) ? htmlspecialchars($post['author']) : 'Unknown Author';
            $date = !empty($post['created_at']) ? date('F j, Y', strtotime($post['created_at'])) : '';
            echo "Posted by $author" . ($date ? " on $date" : "");
          ?>
        </div>
        <?php if (!empty($post['image']) && file_exists($post['image'])): ?>
          <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="post-featured-image">
        <?php else: ?>
          <div class="post-featured-image-placeholder" aria-label="No image">No image</div>
        <?php endif; ?>
        <div class="post-content">
          <?php echo nl2br(htmlspecialchars($post['content'])); ?>
        </div>
      <?php else: ?>
        <h1 class="post-title">Post Not Found</h1>
        <div class="post-content">
          <p>Sorry, the post you are looking for does not exist.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php include 'footer.php'; ?>

  <script>
    function toggleMenu() {
      const menu = document.getElementById('postMenu');
      menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
    }

    document.addEventListener('click', function(event) {
      const menu = document.getElementById('postMenu');
      const toggleBtn = document.querySelector('.menu-toggle');
      if (menu && toggleBtn && !menu.contains(event.target) && !toggleBtn.contains(event.target)) {
        menu.style.display = 'none';
      }
    });
  </script>
</body>
</html>
