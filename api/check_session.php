<?php
session_start();

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    echo json_encode([
        'success' => false,
        'logged_in' => false,
        'message' => 'Not logged in'
    ]);
    exit();
}

// Return user info
echo json_encode([
    'success' => true,
    'logged_in' => true,
    'user_id' => $_SESSION['user_id'],
    'user_email' => $_SESSION['user_email'],
    'user_name' => $_SESSION['user_name'] ?? 'User',
    'role' => $_SESSION['role'] ?? 'voter'
]);

exit();
?>
