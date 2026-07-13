<?php
session_start();
include "db.php";

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if (empty($email) || empty($password)) {
    echo "Email and password are required";
    exit();
}

// Escape input for SQL safety
$email = mysqli_real_escape_string($conn, $email);
$hashedPassword = md5($password);

$sql = "SELECT id, name, email, role FROM users WHERE email = '$email' AND password = '$hashedPassword'";
$result = mysqli_query($conn, $sql);

header('Content-Type: application/json');

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $_SESSION["user_id"] = $user['id'];
    $_SESSION["user_name"] = $user['name'];
    $_SESSION["user_email"] = $user['email'];
    $_SESSION["role"] = isset($user['role']) ? $user['role'] : 'voter';
    
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'role' => $_SESSION["role"]
    ]);
} else {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email or password'
    ]);
}
?>