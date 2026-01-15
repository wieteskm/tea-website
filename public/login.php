<?php
session_start(); // Start the session to check user login status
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
      </ul>
    </div>
  </nav>

  <main class = "flex-fill">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
      <div class="card p-4 shadow login-window" style="width: 350px;">
          <h3 class="card-title text-center mb-3 login-text">Login</h3>
          <?php if (isset($_GET['error'])): ?> <!-- Alert for login errors if it occurs -->
            <div class="alert alert-danger text-center">
                Invalid username or password.
            </div>
          <?php endif; ?>
          <form action="src/login_process.php" method="post"> <!-- Form to process login with data beeing handled at login_process(after redirecting) -->
          <div class="mb-3">
              <label for="username" class="form-label login-text">Username</label>
              <input type="text" class="form-control login-input" id="username" name="username" required>
          </div>
          <div class="mb-3">
              <label for="password" class="form-label login-text">Password</label>
              <input type="password" class="form-control login-input" id="password" name="password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 login-btn">Log In</button>
          <p class="text-center mt-2 register-link"><a href="register.php">Register</a></p> <!-- Link to registration page for new users -->
          </form>
      </div>
    </div>   
  </main>

  <footer class="footer text-center py-3">
    © 2025 Tea Site | Contact: myMail@fmail.com<br>
    All images are from public domain
  </footer>
    
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="js/script.js"></script>
</body>
</html>
