<?php
session_start();
require_once __DIR__ . '/src/db.php'; // database handler

// Get product ID from URL
$good_id = (int)($_GET['id'] ?? 1);

// Fetch product info
$stmt = $pdo->prepare(
    "SELECT name, description, image, stock, price
     FROM shop_goods
     WHERE id = ?"
);
$stmt->execute([$good_id]); //execute query with product id
$good = $stmt->fetch();

if (!$good) {
    die("Good not found.");
}

// Fetch gallery images
$stmt = $pdo->prepare(
    "SELECT src, title, caption
     FROM good_images
     WHERE good_id = ?"
);
$stmt->execute([$good_id]);
$gallery_images = $stmt->fetchAll();

$cover_image = $good['image'];
?>

<!DOCTYPE html>
<html lang="eng">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
    <div class="container mt-4">

      <div class="row">
        <!-- LEFT: CAROUSEL -->
        <div class="col-md-6">
          <?php if (!empty($gallery_images)): ?>
            <div id="shop_Carousel" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="6000">

              <!-- INDICATORS -->
              <div class="carousel-indicators">
                <?php foreach ($gallery_images as $index => $img): ?>
                  <button
                    type="button"
                    data-bs-target="#shop_Carousel"
                    data-bs-slide-to="<?= $index ?>"
                    class="<?= $index === 0 ? 'active' : '' ?>"
                    <?= $index === 0 ? 'aria-current="true"' : '' ?>
                  ></button>
                <?php endforeach; ?>
              </div>

              <!-- SLIDES -->
              <div class="carousel-inner">
                <?php foreach ($gallery_images as $index => $img): ?>
                  <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <img
                      src="<?= htmlspecialchars($img['src']) ?>"
                      class="d-block w-100 carousel-img"
                      alt="<?= htmlspecialchars($img['title'] ?? '') ?>"
                    >
                    <?php if (!empty($img['title']) || !empty($img['caption'])): ?>
                      <div class="carousel-caption d-none d-md-block">
                        <h5><?= htmlspecialchars($img['title'] ?? '') ?></h5>
                        <p><?= htmlspecialchars($img['caption'] ?? '') ?></p>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>

              <!-- CONTROLS -->
              <button class="carousel-control-prev" type="button" data-bs-target="#shop_Carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#shop_Carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <h2 class="text-primary-header"><?= htmlspecialchars($good['name']) ?></h2>

          <p class="fs-3 fw-bold mb-3 shop-price">
            €<?= number_format($good['price'], 2) ?> 25g
          </p>

          <form method="post" action="src/add_to_cart.php" class="mb-4"> <!-- Form to add product to cart -->
            <input type="hidden" name="good_id" value="<?= $good_id ?>">

            <div class="mb-3 w-50">
              <label for="quantity" class="form-label form-shop">Quantity:</label>
              <input
                type="number"
                id="quantity"
                name="quantity"
                class="form-control shop-input"
                value="1"
                min="1"
                max="<?= (int)$good['stock'] ?>"
              >
              <!-- max is limited by stock of the good-->
            </div>

            <button type="submit" class="btn btn-success btn-lg">
              Add to cart
            </button>
          </form>

          <p class="text-muted">
            Available: <?= (int)$good['stock'] ?> units
          </p>
        </div>
      </div>

      <!-- DESCRIPTION -->
      <div class="row mt-4">
        <div class="col-12">
          <h3 class = "text-normal-header">Description</h3>
          <p class = "bottom_text"><?= nl2br(htmlspecialchars($good['description'])) ?></p>
        </div>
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
