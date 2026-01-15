<?php
session_start();

// Logging in required for checkout
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

// Showing modal after successful checkout
$showModal = !empty($_SESSION['checkout_success']);
if ($showModal) {
    unset($_SESSION['checkout_success']);
}

// Final total calculation for display
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$error = $_GET['error'] ?? ''; // Error handling for address or stock issues
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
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

<main class="flex-fill">
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-8">

        <div class="card p-4 shadow">
        <h3 class="mb-3 checkout-header">Checkout</h3>

        <?php if (!$showModal && $error === 'address'): ?>
        <div class="alert alert-danger">
            Please enter a valid delivery address.
        </div>

        <?php elseif (!$showModal && $error === 'stock'): ?>
        <div class="alert alert-danger">
            One or more products are no longer available in the selected quantity.
            Please review your cart.
        </div>
        <?php endif; ?>

        <?php if (!$showModal && !empty($cart)): ?>

        <!-- CART -->
        <div style="max-height:300px; overflow-y:auto;">
          <?php foreach ($cart as $item): ?>
          <div class="d-flex border-bottom py-2 align-items-center">
              <strong class="flex-grow-1"><?= htmlspecialchars($item['name']) ?></strong>
              <span>x<?= $item['quantity'] ?></span>
              <span class="ms-3">€<?= number_format($item['price'], 2) ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <p class="text-end mt-3">
          <strong>Total: €<?= number_format($total, 2) ?></strong>
        </p>

        <!-- DELIVERY ADDRESS -->
        <form method="post" action="src/checkout_process.php">
          <div class="mb-3">
            <h3 class="mb-3 checkout-header">Delivery address</h3>
            <textarea name="delivery_address" class="form-control checkout-input" rows="3" required></textarea>
          </div>
          <button class="btn btn-success w-100 btn-lg">Place order</button>
        </form>

        <?php elseif (!$showModal): ?>

        <div class="alert alert-info">Your cart is empty.</div>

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

<!-- MODAL for successful purchase -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-success">Purchase Completed</h5>
      </div>
      <div class="modal-body">
        Your order has been placed successfully.
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($showModal): ?>
<script>
document.addEventListener("DOMContentLoaded", () => { // Show modal and redirect after 3 seconds
    const modal = new bootstrap.Modal(
        document.getElementById('successModal')
    );
    modal.show();
    setTimeout(() => {
        window.location.href = "index.php";
    }, 3000);
});
</script>
<?php endif; ?>

</body>
</html>