<?php
// Load configuration first (before any session starts)
require_once 'config.php';
// Include session check to ensure user is authenticated
require_once 'session_check.php';
// Include resource authorization functions
require_once 'resource_auth_functions.php';

$pdo = require 'db.php';
$currentUser = getCurrentUser();

$posts = [];
if ($pdo) {
  $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
  $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getExcerpt(string $content, int $length = 50): string {
  $plain = strip_tags($content);
  if (mb_strlen($plain) > $length) {
    return mb_substr($plain, 0, $length) . '...';
  }
  return $plain;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - Writewise</title>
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
      min-height: calc(100vh - 60px - 300px); /* Account for navbar and footer */
    }

    .dashboard-container {
      max-width: 1000px;
      margin: 0 auto;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }

    .header h2 {
      color: #00bfff;
    }

    .create-btn {
      background-color: #00bfff;
      color: #000;
      padding: 0.6rem 1rem;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }

    .create-btn:hover {
      background-color: #009acd;
    }

    .post-list {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .post-item {
      background-color: #1a1a1a;
      padding: 1rem;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      cursor: pointer;
      gap: 1rem;
    }

    .post-thumbnail {
      width: 80px;
      height: 60px;
      object-fit: cover;
      border-radius: 6px;
      background-color: #333;
      flex-shrink: 0;
    }

    .post-thumbnail-placeholder {
      width: 80px;
      height: 60px;
      background-color: #333;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-size: 0.7rem;
      text-align: center;
      flex-shrink: 0;
    }

    .post-item a {
      text-decoration: none;
      color: inherit;
      display: block;
      flex: 1;
    }

    .post-info h3 {
      margin: 0;
      color: #00bfff;
    }

    .post-info p {
      margin: 0.5rem 0 0 0;
      color: #ccc;
      font-size: 0.95rem;
    }

    .menu-toggle {
      background: none;
      border: none;
      font-size: 1.5rem;
      color: #00bfff;
      cursor: pointer;
      margin-left: 1rem;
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

      .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="main-content">
    <div class="dashboard-container">
      <?php displayErrorMessage(); ?>
      <?php displaySuccessMessage(); ?>
      <div class="header">
        <h2>Welcome back, <?php echo htmlspecialchars($currentUser['name']); ?> 👋</h2>
        <a href="create.php" class="create-btn">+ Create Post</a>
      </div>

      <div class="post-list">
        <?php if (empty($posts)): ?>
          <div class="post-item" tabindex="0">
            <div class="post-thumbnail-placeholder" aria-label="No posts yet">No posts yet.</div>
            <div class="post-info">
              <h3>No Posts</h3>
              <p>Be the first to create a post!</p>
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($posts as $index => $post): ?>
            <div class="post-item" onclick="window.location.href='details.php?id=<?php echo $post['id']; ?>'" tabindex="0" aria-labelledby="post-title-<?php echo $post['id']; ?>">
              <?php if (!empty($post['image']) && file_exists($post['image'])): ?>
                <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="post-thumbnail">
              <?php else: ?>
                <div class="post-thumbnail-placeholder" aria-label="No image">No image</div>
              <?php endif; ?>
              <a href="details.php?id=<?php echo $post['id']; ?>" onclick="event.stopPropagation();">
                <div class="post-info">
                  <h3 id="post-title-<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></h3>
                  <p><?php echo htmlspecialchars(getExcerpt($post['content'])); ?></p>
                </div>
              </a>
              <?php if (canEditPost($pdo, $currentUser['id'], $post['id']) || canDeletePost($pdo, $currentUser['id'], $post['id'])): ?>
                <button class="menu-toggle" onclick="event.stopPropagation(); toggleMenu('postMenu<?php echo $post['id']; ?>')" aria-label="Open menu for <?php echo htmlspecialchars($post['title']); ?>">&#8942;</button>
                <div class="menu-dialog" id="postMenu<?php echo $post['id']; ?>">
                  <?php if (canEditPost($pdo, $currentUser['id'], $post['id'])): ?>
                    <a href="update.php?id=<?php echo $post['id']; ?>" onclick="event.stopPropagation();">Edit</a>
                  <?php endif; ?>
                  <?php if (canDeletePost($pdo, $currentUser['id'], $post['id'])): ?>
                    <a href="delete.php?id=<?php echo $post['id']; ?>" onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this post?')">Delete</a>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>

  <script>
    function toggleMenu(menuId) {
      const menu = document.getElementById(menuId);
      menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
    }

    document.addEventListener('click', function(event) {
      const menus = document.querySelectorAll('.menu-dialog');
      const toggleBtns = document.querySelectorAll('.menu-toggle');

      let clickedOnMenu = false;
      let clickedOnToggle = false;

      menus.forEach(menu => {
        if (menu.contains(event.target)) clickedOnMenu = true;
      });

      toggleBtns.forEach(btn => {
        if (btn.contains(event.target)) clickedOnToggle = true;
      });

      if (!clickedOnMenu && !clickedOnToggle) {
        menus.forEach(menu => {
          menu.style.display = 'none';
        });
      }
    });
  </script>
</body>
</html>
