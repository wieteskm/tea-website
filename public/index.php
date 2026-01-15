<?php
session_start(); // Starting a php session(necessary for login state management)
?>
<!DOCTYPE html>
<html lang="eng">
<head>  <!-- Metadata -->
  <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- My CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="index_bg_image d-flex flex-column min-vh-100"> <!-- Body with background image and flexbox for sticky footer -->
  <header>
    <h1>Tea 茶</h1>
  </header>

 <nav class="navbar navbar-expand-lg sticky-top my-navbar"> <!-- Navigation bar -->
    <div class="container">
      <a class="navbar-brand text-white" href="index.php">Home</a>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link text-white" href="article_menu.php">Articles</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="shop.php">Shop</a>
        </li>
        <li class="nav-item"> <!-- Conditional Profile/Login link -->
            <?php if (isset($_SESSION['user'])): ?>
                <a class="nav-link text-white" href="profile.php">Profile</a>
            <?php else: ?>
                <a class="nav-link text-white" href="login.php">Login</a>
            <?php endif; ?> 
        </li>
        <li class="nav-item"> <!-- Conditional Logout link -->
            <?php if (isset($_SESSION['user'])): ?>
                <a class="nav-link text-white" href="src/logout.php">Logout</a>
            <?php endif; ?> 
        </li>
      </ul>
    </div>
  </nav>

  <!-- Main Content -->
  <main class = "flex-fill">
    <div class="container">
      <h2 class="text-primary-header">Welcome to my Tea site!</h2>
      <p class="lead">
        The site dedicated to everyone's favourite beverage. You can find here a great variety of articles and 
        a shop with all kinds of tea. Please enjoy your stay! ^_^
      </p>
    </div>

    <!-- Carousel for photos -->
    <div id="index_Carousel"
        class="carousel slide"
        data-bs-ride="carousel"
        data-bs-interval="6000">

      <!-- Indicators -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#index_Carousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
        <button type="button" data-bs-target="#index_Carousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#index_Carousel" data-bs-slide-to="2"></button>
      </div>

      <div class="carousel-inner">

        <div class="carousel-item active">
          <img src="img/20090912_Moganshan_4928.jpg" class="d-block w-100 carousel-img" alt="Tea plantation">
          <div class="carousel-caption d-none d-md-block">
            <h5>Tea plantation</h5>
            <p>Moganshan tea fields</p>
          </div>
        </div>

        <div class="carousel-item">
          <img src="img/Cherry_Resort_inside_Temi_Tea_Garden,_Namchi,_Sikkim.jpg" class="d-block w-100 carousel-img" alt="Temi Tea Garden">
          <div class="carousel-caption d-none d-md-block">
            <h5>Temi Tea Garden</h5>
            <p>Sikkim, India</p>
          </div>
        </div>

        <div class="carousel-item">
          <img src="img/Cameron_tea_plantation.jpg" class="d-block w-100 carousel-img" alt="Cameron Highlands">
          <div class="carousel-caption d-none d-md-block">
            <h5>Cameron Highlands</h5>
            <p>Malaysia</p>
          </div>
        </div>

      </div>

      <!-- Arrows -->
      <button class="carousel-control-prev" type="button" data-bs-target="#index_Carousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>

      <button class="carousel-control-next" type="button" data-bs-target="#index_Carousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>

    <div class="container">
      <h2 class="text-normal-header">About Tea</h2>
      <p class="bottom_text"> <!-- Added custom class for bottom text styling -->
        Tea is an aromatic beverage commonly prepared by pouring hot or boiling water over cured or fresh tea leaves.
        After water, it is the most widely consumed drink in the world. There are many different types of tea, 
        including black, green, white, oolong, and herbal teas, each with its own unique flavor profile and health benefits.
        Tea has a rich cultural history and is often associated with various rituals and ceremonies around the world.
      </p>
    </div>
  </main>
  
  <footer class="footer text-center py-3"> <!-- Sticky footer -->
    © 2025 Tea Site | Contact: myMail@fmail.com<br>
    All images are from public domain
  </footer>

  <!-- Bootstrap JS(I dont use it, only for design and scaling purposes) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="js/script.js"></script><!-- My JS(dont use it, only for design and scaling purposes) -->
</body>
</html>
