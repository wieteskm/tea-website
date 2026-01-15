<?php
session_start();
require_once __DIR__ . '/src/db.php';

// ===============================
// Fetch shop goods from DB
$stmt = $pdo->query(
    "SELECT id, name, image, price, created_at
     FROM shop_goods
     ORDER BY created_at DESC"
);

$shop_goods = $stmt->fetchAll();
?>



<!DOCTYPE html>
<html lang="eng">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- Twój CSS -->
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
    <div class="container">
      <h2 class="text-primary-header">Shop</h2>

      <?php if (count($shop_goods) === 0): ?>
          <p>No goods yet.</p>
      <?php endif; ?>

        <div class="row g-4">
            <?php foreach ($shop_goods as $good): ?>
            <div class="col-sm-6 col-md-4 col-lg-3 shop_good">

                <div class="card shadow article-card position-relative h-100">

                <!-- IMAGE (TOP) -->
                <img
                    src="<?= htmlspecialchars($good['image']) ?>"
                    class="img-fluid img-shop"
                    alt="<?= htmlspecialchars($good['name']) ?>"
                >

                <!-- TEXT -->
                <div class="card-body text-center product-overlay">
                    <h5 class="card-title"><?= htmlspecialchars($good['name']) ?></h5>
                </div>

                <div class="card-footer text-center product-overlay">
                    25g €<?= htmlspecialchars($good['price']) ?>
                </div>

                <a href="shop_good.php?id=<?= $good['id'] ?>" class="stretched-link"></a>

                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
  </main>



  <footer class="footer text-center py-3">
    © 2025 Tea Site | Contact: myMail@fmail.com<br>
    All images are from public domain
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="js/script.js"></script>
</body>
</html>
