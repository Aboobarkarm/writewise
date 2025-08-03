<?php

$pdo = require 'db.php';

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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Writewise - Home</title>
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

    header {
      text-align: center;
      margin-bottom: 2rem;
    }

    header h1 {
      color: #00bfff;
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }

    .post-list {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      max-width: 800px;
      margin: 0 auto;
    }

    .post-card {
      background-color: #1a1a1a;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.1);
    }

    .post-card h2 {
      color: #00bfff;
      margin-bottom: 0.5rem;
      font-size: 1.25rem;
    }

    .post-card p {
      color: #ccc;
      line-height: 1.6;
    }

    .post-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 1rem;
      background-color: #333;
    }

    .post-image-placeholder {
      width: 100%;
      height: 200px;
      background-color: #333;
      border-radius: 8px;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-size: 0.9rem;
    }

    .read-more {
      display: inline-block;
      margin-top: 1rem;
      color: #00bfff;
      text-decoration: none;
      font-weight: bold;
      cursor: pointer;
      background: none;
      border: none;
      padding: 0;
      font: inherit;
    }

    .read-more:hover {
      text-decoration: underline;
    }

    @media (max-width: 600px) {
      .main-content {
        padding: 1rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>
  
  <div class="main-content">
    <header>
      <h1>Welcome to Writewise</h1>
      <p>Explore recent blog posts from our writers</p>
    </header>

    <section class="post-list">
      <?php if (empty($posts)): ?>
        <div class="post-card">
          <div class="post-image-placeholder" aria-label="No posts yet">No posts yet.</div>
          <h2>No Posts</h2>
          <p>Be the first to create a post!</p>
        </div>
      <?php else: ?>
        <?php foreach ($posts as $index => $post): ?>
          <article class="post-card" aria-labelledby="post-title-<?php echo $post['id']; ?>">
            <?php if (!empty($post['image']) && file_exists($post['image'])): ?>
              <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="post-image">
            <?php else: ?>
              <div class="post-image-placeholder" aria-label="No image">No image</div>
            <?php endif; ?>
            <h2 id="post-title-<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></h2>
            <p>
              <?php echo htmlspecialchars(getExcerpt($post['content'])); ?>
            </p>
            <?php if (mb_strlen(strip_tags($post['content'])) > 50): ?>
              <button
                type="button"
                class="read-more"
                aria-expanded="false"
                aria-controls="post-content-<?php echo $post['id']; ?>"
                onclick="
                  const content = document.getElementById('post-content-<?php echo $post['id']; ?>');
                  const btn = this;
                  if (content.style.display === 'block') {
                    content.style.display = 'none';
                    btn.setAttribute('aria-expanded', 'false');
                    btn.textContent = 'Read more';
                    btn.style.color = '#00bfff';
                  } else {
                    content.style.display = 'block';
                    btn.setAttribute('aria-expanded', 'true');
                    btn.textContent = 'Show less';
                    btn.style.color = '#00bfff';
                  }
                "
                aria-label="Read more about <?php echo htmlspecialchars($post['title']); ?>"
              >
                Read more
              </button>
              <div id="post-content-<?php echo $post['id']; ?>" style="display: none;" tabindex="0">
                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
