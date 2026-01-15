<?php

//Connecting to the database using PDO(full DB configuration is available in docker files)
// Only user(not admin!) side connection
$host = "db";         
$db   = "tea_db";
$user = "tea_user";
$pass = "teapassword";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options); //logging to user-side database
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}
