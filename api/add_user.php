<?php
include "db.php";

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';   
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validation
if (empty($name) || empty($email) || empty($password)) {
    echo "All fields are required";
    exit();
}

if (strlen($password) < 6) {
    echo "Password must be at least 6 characters";
    exit();
}

// Escape input for SQL safety
$name = mysqli_real_escape_string($conn, $name);
$email = mysqli_real_escape_string($conn, $email);

// Check if email already exists
$checkSQL = "SELECT id FROM users WHERE email = '$email'";
$checkResult = mysqli_query($conn, $checkSQL);

if (mysqli_num_rows($checkResult) > 0) {
    echo "email_exists";
    exit();
}

// Hash password for security
$hashedPassword = md5($password);

// Insert new user with default 'voter' role
$sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashedPassword', 'voter')";

if (mysqli_query($conn, $sql)) {
    echo "success";
} else {
    echo "Database error: " . mysqli_error($conn);
}
?>