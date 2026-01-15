<?php
session_start();

// Połączenie z bazą danych
$mysqli = new mysqli("db", "tea_user", "teapassword", "tea_db");
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

// Download of form data
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$password_again = $_POST['password_again'];
$name = trim($_POST['first_name']);
$lastname = trim($_POST['last_name']);
$date_of_birth = $_POST['date_of_birth'];

// Data validation again(on the server side)

// Username: 5–20, only letters and numbers
if (!preg_match('/^[a-zA-Z0-9]{5,20}$/', $username)) {
    die("Invalid username.");
}

// Email: valid format + length
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 50) {
    die("Invalid email address.");
}

// Password: 8–20, a-z A-Z 0-9 _ - ! @ #
if (!preg_match('/^[a-zA-Z0-9_\-!@#]{8,20}$/', $password)) {
    die("Invalid password format.");
}

// Passwords match
if ($password !== $password_again) {
    die("Passwords do not match.");
}

// First name: 2–30 characters
if (strlen($name) < 2 || strlen($name) > 30) {
    die("Invalid first name.");
}

// Last name: 2–30 characters
if (strlen($lastname) < 2 || strlen($lastname) > 30) {
    die("Invalid last name.");
}

// Date of birth validation
$birthDate = DateTime::createFromFormat('Y-m-d', $date_of_birth);
$today = new DateTime();

if (!$birthDate) {
    die("Invalid date format.");
}

if ($birthDate > $today) {
    die("Date of birth cannot be in the future.");
}

$minDate = new DateTime('1900-01-01');
if ($birthDate < $minDate) {
    die("Date of birth is too early.");
}

// Age >= 18
$age = $today->diff($birthDate)->y;
if ($age < 18) {
    die("You must be at least 18 years old.");
}

// check if username or email already exists in the database
$check = $mysqli->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$check->bind_param("ss", $username, $email); // Protection against SQL injection: username and email are strings
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("Username or email already exists.");
}
$check->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Password hashing for security reasons

// Inserting the user into the database
$stmt = $mysqli->prepare(
    "INSERT INTO users (username, email, password, name, lastname, date_of_birth)
     VALUES (?, ?, ?, ?, ?, ?)" // Where we insert the data into the database
);
$stmt->bind_param(  // What data we insert into the database
    "ssssss", // string types for all fields(protection against SQL injection)
    $username,
    $email,
    $hashedPassword, // we send the hashed password to the database instead of the plain one
    $name,
    $lastname,
    $date_of_birth
); // Order of the variables must match the order of the fields in the INSERT statement above   

if ($stmt->execute()) { // Successful execution of the query
    header("Location: ../login.php?registered=1"); // Redirecting to login page after successful registration
    exit;
} else {
    die("Registration failed: " . $stmt->error); // Display error message if registration fails
}

$stmt->close();
$mysqli->close();
?>