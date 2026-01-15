<?php
session_start();

require_once __DIR__ . '/db.php'; // Including database connection

// Retrieving form data
$good_id = isset($_POST['good_id']) ? (int)$_POST['good_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($good_id <= 0 || $quantity <= 0) {
    header("Location: ../shop.php");
    exit;
}

// Fetch product from DB
$stmt = $pdo->prepare(
    "SELECT id, name, price, image, stock
     FROM shop_goods
     WHERE id = ?"
);
$stmt->execute([$good_id]); // Executing query for product with given id
$good = $stmt->fetch();

if (!$good) {
    die("Product not found");
}

// Cart initialization
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Adding to cart logic and changing quantity if product already exists in cart
if (isset($_SESSION['cart'][$good_id])) {

    $_SESSION['cart'][$good_id]['quantity'] += $quantity;

    if ($_SESSION['cart'][$good_id]['quantity'] > $good['stock']) {
        $_SESSION['cart'][$good_id]['quantity'] = (int)$good['stock'];
    } // Limiting quantity to available stock

} else {

    // New product added to cart if its not already there
    $_SESSION['cart'][$good_id] = [
        'id'       => (int)$good['id'],
        'name'     => $good['name'],
        'price'    => (float)$good['price'],
        'quantity' => min($quantity, (int)$good['stock']),
        'image'    => $good['image']
    ];
}

// Redirecting back to shop cart at the profile page
header("Location: ../profile.php");
exit;
