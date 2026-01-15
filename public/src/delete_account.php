<?php
session_start();
require_once __DIR__ . "/db.php";

// Only logged-in users can delete their accounts
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$userId = $_SESSION['user']['id'];

try {
    // User deletion query
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$userId]);

    // Clear session
    $_SESSION = [];
    session_destroy();

    // Redirect
    header("Location: ../index.php");
    exit;

} catch (PDOException $e) {
    // Fallback in case of error
    header("Location: ../profile.php?error=delete_failed");
    exit;
}