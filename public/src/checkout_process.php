<?php
session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user'])) { // User has to be loged in to proceed
    header("Location: ../login.php");
    exit;
}

if (empty($_SESSION['cart'])) { // If cart is empty, redirect to profile
    header("Location: ../profile.php");
    exit;
}

$deliveryAddress = trim($_POST['delivery_address'] ?? ''); // Getting delivery address from POST data

if ($deliveryAddress === '') { // If address is empty, redirect back with error
    header("Location: ../checkout.php?error=address");
    exit;
}

$total = 0;

foreach ($_SESSION['cart'] as &$item) { // Checking stock for each item in the cart

    $productId = $item['id'] ?? $item['product_id'] ?? null;
    if (!$productId) {
        continue;
    }

    $stmt = $pdo->prepare("SELECT stock FROM shop_goods WHERE id = ?");
    $stmt->execute([$productId]);
    $row = $stmt->fetch();

    if (!$row || $row['stock'] <= 0) {
        header("Location: ../checkout.php?error=stock");
        exit;
    }

    if ($item['quantity'] > $row['stock']) {
        $item['quantity'] = (int)$row['stock'];
    }

    $total += $item['price'] * $item['quantity'];
}

$stmt = $pdo->prepare( // Creating new order query in the database
    "INSERT INTO orders (user_id, total_price, delivery_address)
     VALUES (?, ?, ?)"
);
$stmt->execute([ // executing the query with user id, total price and delivery address
    $_SESSION['user']['id'],
    $total,
    $deliveryAddress
]);

$orderId = $pdo->lastInsertId(); // Getting the id of the newly created order

foreach ($_SESSION['cart'] as $item) { // For each item in the cart, we update stock and create order items

    $productId = $item['id'] ?? $item['product_id']; 

    $pdo->prepare( // Updating stock for the product
        "UPDATE shop_goods SET stock = stock - ? WHERE id = ?"
    )->execute([$item['quantity'], $productId]);

    $pdo->prepare( // Inserting order item into order_items table
        "INSERT INTO order_items
         (order_id, product_id, product_name, product_price, quantity)
         VALUES (?, ?, ?, ?, ?)"
    )->execute([ // executing the query with order id, product id, name, price and quantity
        $orderId,
        $productId,
        $item['name'],
        $item['price'],
        $item['quantity']
    ]);
}

unset($_SESSION['cart']); // Clearing the cart after successful checkout
$_SESSION['checkout_success'] = true;

header("Location: ../checkout.php"); // Redirecting to checkout page with success message
exit;
