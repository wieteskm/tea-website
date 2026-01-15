<?php
session_start();
require_once "db.php"; // Checking if the database connection is available(its done via db.php) 


// All data is received via POST method from login.php form

// Checking if username and password are provided
if (empty($_POST['username']) || empty($_POST['password'])) {
    die("Missing login data.");
}

$username = trim($_POST['username']); // Trim removes whitespace from the beginning and end of a string
$password = $_POST['password'];

// We do a query to get user data based on the provided username
$stmt = $pdo->prepare(
    "SELECT id, username, password FROM users WHERE username = ?"
);
$stmt->execute([$username]);
$user = $stmt->fetch();

// Checking if user exists and password is correct
if ($user && password_verify($password, $user['password'])) {

    // Saving to session(provides that user will be logged in until session ends or he logs out)
    $_SESSION['user'] = [ // session variable 'user' storing user id and username. Now user can access user-only features
        "id" => $user['id'],
        "username" => $user['username']
    ];

    // Redirecting after successful login
    header("Location: ../index.php");
    exit;

} else {
    // Invalid credentials
    header("Location: ../login.php?error=1");
    exit;
}
