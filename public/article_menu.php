<?php
session_start();
require_once __DIR__ . '/src/db.php';

// Retrieving all articles from the database
$stmt = $pdo->query("
    SELECT id, title, preview, cover_image
    FROM articles
    ORDER BY created_at DESC
");

$articles = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <title>Articles</title>
</head>

<body class="index_bg_image d-flex flex-column min-vh-100">
<header>
  <h1>Tea 茶</h1>
</header>

<nav class="navbar navbar-expand-lg sticky-top my-navbar">
    <div class="container">
      <a class="navbar-brand text-white" href="index.php">Home</a>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link text-white" href="article_menu.php">Articles</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="shop.php">Shop</a>
        </li>
        <li class="nav-item">
            <?php if (isset($_SESSION['user'])): ?>
                <a class="nav-link text-white" href="profile.php">Profile</a>
            <?php else: ?>
                <a class="nav-link text-white" href="login.php">Login</a>
            <?php endif; ?> 
        </li>
        <li class="nav-item">
            <?php if (isset($_SESSION['user'])): ?>
                <a class="nav-link text-white" href="src/logout.php">Logout</a>
            <?php endif; ?> 
        </li>
      </ul>
    </div>
  </nav>

  <main class = "flex-fill">
    <div class="container">
      <h2 class="text-primary-header">Articles</h2>

      <?php if (count($articles) === 0): ?> <!-- If no articles found -->
          <p>No articles yet.</p>
      <?php endif; ?>

      <?php foreach ($articles as $article): ?> <!-- Looping trough all articles-->
        <div class="card mb-3 shadow article-card position-relative">
          <div class="row g-0">

            <!-- Article cover image -->
            <div class="col-md-2 card-img">
              <img
                src="<?= htmlspecialchars($article['cover_image']) ?>"
                class="img-fluid h-100 object-fit-cover"
                alt="<?= htmlspecialchars($article['title']) ?>"
              >
            </div>

            <!-- Article title and preview from database -->
            <div class="col-md-9">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($article['title']) ?></h5>
                <p class="card-text">
                  <?= htmlspecialchars($article['preview']) ?>
                </p>
                <a href="article.php?id=<?= $article['id'] ?>" class="stretched-link"></a>
                <!--Full article link redirection-->
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
  <footer class="footer text-center py-3">
    © 2025 Tea Site | Contact: myMail@fmail.com<br>
    All images are from public domain
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
