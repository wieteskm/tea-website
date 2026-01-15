<?php
session_start();
require_once __DIR__ . '/src/db.php';

// Get article ID from URL
$article_id = (int)($_GET['id'] ?? 1);

// Fetch article query
$stmt = $pdo->prepare(
    "SELECT title, content, cover_image
     FROM articles
     WHERE id = ?"
);
$stmt->execute([$article_id]); // query execution for article id
$article = $stmt->fetch();

if (!$article) {
    die("Article not found."); // error message if article not found
}
// Fetch gallery images
$stmt = $pdo->prepare(
    "SELECT src, title, caption
     FROM images
     WHERE article_id = ?"
);
$stmt->execute([$article_id]); // Same thing for gallery images
$gallery_images = $stmt->fetchAll();

$cover_image = $article['cover_image']; // Cover image from articles table
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($article['title']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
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
      <div class="container my-4">
        <h2 class="text-primary-header"><?= htmlspecialchars($article['title']) ?></h2>

        <?php if (!empty($gallery_images)): ?> <!-- If there are gallery images -->
        <div id="article_Carousel" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="6000">

            <div class="carousel-indicators">
                <?php foreach ($gallery_images as $index => $img): ?>
                    <button type="button" data-bs-target="#article_Carousel" data-bs-slide-to="<?= $index ?>" <?= $index === 0 ? 'class="active" aria-current="true"' : '' ?>></button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php foreach ($gallery_images as $index => $img): ?> <!-- Looping through gallery images -->
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <img src="<?= htmlspecialchars($img['src']) ?>" class="d-block w-100 carousel-img" alt="<?= htmlspecialchars($img['title'] ?? '') ?>">
                    <?php if (!empty($img['title']) || !empty($img['caption'])): ?>
                    <div class="carousel-caption d-none d-md-block">
                        <h5><?= htmlspecialchars($img['title'] ?? '') ?></h5>
                        <p><?= htmlspecialchars($img['caption'] ?? '') ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#article_Carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#article_Carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        <?php endif; ?>

        <p class="lead"><?= nl2br(htmlspecialchars($article['content'])) ?></p>
        <!-- Displaying article main content-->
      </div>
  </main>


  <footer class="footer text-center py-3">
    © 2025 Tea Site | Contact: myMail@fmail.com<br>
    All images are from public domain
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
