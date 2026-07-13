<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/index.html");
    exit();
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Not an admin - redirect to login
    header("Location: ../frontend/index.html");
    exit();
}
?>
