<?php
session_start();

// Cart update script handling quantity changes and product removals
$cart = $_SESSION['cart'] ?? [];

$productId = $_POST['product_id'] ?? null; // Product ID to update
$remove = isset($_POST['remove']); // Flag to indicate removal
$quantity = intval($_POST['quantity'] ?? 1); // New quantity to set

// Where to redirect after update
$redirect = $_POST['redirect'] ?? $_SERVER['HTTP_REFERER'] ?? 'profile.php';

if ($productId !== null && isset($cart[$productId])) {
    if ($remove) {
        // Remove product
        unset($cart[$productId]);
    } else {
        // Setting new quantity
        if ($quantity > 0) {
            $cart[$productId]['quantity'] = $quantity;
        } else {
            unset($cart[$productId]);
        }
    }
    $_SESSION['cart'] = $cart;
}

// Redirect back to where the request came from
header("Location: $redirect");
exit;