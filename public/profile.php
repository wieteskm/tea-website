<?php
session_start();
require_once "src/db.php";

if (!isset($_SESSION['user'])) {// security: if not logged in, redirect to login
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user']['id']; // Get data about current user

// SQL query to get user info
$stmt = $pdo->prepare(
    "SELECT username, name, lastname, email, date_of_birth
     FROM users
     WHERE id = ?"
);
$stmt->execute([$userId]);// execute query with current user id
$user = $stmt->fetch();

if (!$user) {
    die("User not found."); // if user is not found, stop execution
}

// If user already has a cart then we use it, otherwise we create an empty one
$cart = $_SESSION['cart'] ?? [];

$stocks = [];

if (!empty($cart)) { // if cart is not empty, we get stock info for each product in the cart
    $ids = array_column($cart, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(//SQL query to get stock info for products in the cart
        "SELECT id, stock FROM shop_goods WHERE id IN ($placeholders)"
    );
    $stmt->execute($ids);

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) { // we store stock info in an associative array
        $stocks[$row['id']] = (int)$row['stock'];
    }
}


// Sum of the prices in the cart
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="eng">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<title>Your Profile</title>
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

<main class="flex-fill">
<div class="container my-5">
<div class="row">

<!-- Profile-->
<div class="col-md-6 mb-3">
<div class="card p-4 shadow profile-data">
<h3 class="mb-3 profile-header">Your Profile</h3>
<p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
<p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
<p><strong>Last name:</strong> <?= htmlspecialchars($user['lastname']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
<p><strong>Date of birth:</strong> <?= htmlspecialchars($user['date_of_birth']) ?></p>
<hr>
<button class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
    Delete account
</button>
</div>
</div>

<!-- Cart -->
<div class="col-md-6 mb-3">
<div class="card p-4 shadow">
<h3 class="mb-3 profile-header">Your Cart</h3>

<?php if (!empty($cart)): ?> <!-- If cart is not empty its content is displayed-->

<div style="max-height:300px; overflow-y:auto;">

<?php foreach ($cart as $item): ?> <!-- For each item in the cart we display its data taken from database-->
<div class="d-flex align-items-center border-bottom py-2">

    <img src="<?= htmlspecialchars($item['image']) ?>" width="60" class="rounded me-3">

    <div class="flex-grow-1">
        <strong><?= htmlspecialchars($item['name']) ?></strong><br>
        €<?= number_format($item['price'], 2) ?>
    </div>

    <!-- CHANGE QUANTITY -->
    <form method="post" action="src/update_cart.php" class="d-inline-block me-2">
        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
        <input type="hidden" name="redirect" value="../profile.php">
        <input type="number"
          name="quantity"
          value="<?= $item['quantity'] ?>"
          min="1"
          max="<?= $stocks[$item['id']] ?? $item['quantity'] ?>" 
          class="form-control form-control-sm quantity-input cart-input"
          style="width:70px" 
          data-max="<?= $stocks[$item['id']] ?? $item['quantity'] ?>">
    </form> <!-- maximum quantity is specified by stock -->

    <!-- REMOVE PRODUCT -->
    <form method="post" action="src/update_cart.php" class="d-inline-block">
        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
        <input type="hidden" name="remove" value="1">
        <input type="hidden" name="redirect" value="../profile.php">
        <button class="btn btn-sm btn-danger">✕</button>
    </form>

</div>
<?php endforeach; ?>

</div>

<hr>

<p class="fs-5 text-end">
  <strong>Total:</strong> €<?= number_format($total, 2) ?>
</p>

<a href="checkout.php" class="btn btn-success w-100">
Go to checkout
</a>

<?php else: ?>
  <p>Your cart is empty.</p>
<?php endif; ?>

</div>
</div>

</div>
</div>
</main>

<footer class="footer text-center py-3">
© 2025 Tea Site | Contact: myMail@fmail.com<br>
All images are from public domain
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true"> <!-- Modal for deleting user account -->
  <div class="modal-dialog modal-dialog-centered"> 
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title text-danger">Delete account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p class = "bottom_text">
          Are you sure you want to delete your account?<br>
          <strong>This action cannot be undone.</strong>
        </p>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary modal-btn" data-bs-dismiss="modal">
          Cancel
        </button>

        <form method="post" action="src/delete_account.php"> <!-- After clicking the button, user account is deleted -->
          <button class="btn btn-danger">
            Yes, delete my account
          </button>
        </form>
      </div>

    </div>
  </div>
</div>
</body>
<script> // Script for handling quantity changes in the cart
document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', () => {
        const max = parseInt(input.dataset.max);
        let value = parseInt(input.value);

        if (isNaN(value) || value < 1) {
            value = 1;
        }

        if (value > max) { // if user tries to set quantity higher than stock, we set it to maximum available
            value = max; 
        }

        input.value = value;
        input.form.submit();
    });
});
</script>
</html>