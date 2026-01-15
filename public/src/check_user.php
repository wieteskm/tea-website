<?php
require_once __DIR__ . "/db.php";

$response = [
    "username" => false,
    "email" => false
];

if (!empty($_POST['username'])) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    if ($stmt->fetch()) {
        $response['username'] = true;
    }
}

if (!empty($_POST['email'])) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    if ($stmt->fetch()) {
        $response['email'] = true;
    }
}

echo json_encode($response);