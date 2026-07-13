<?php
header('Content-Type: application/json');
session_start();

// Check if user is authenticated
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Include database connection
include "db.php";

// Get user role
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'voter';

// Build query based on user role
if ($user_role === 'admin') {
    // Admin sees all elections
    $sql = "SELECT id, title, start_date, end_date, status, created_at FROM elections ORDER BY created_at DESC";
} else {
    // Voter sees only completed elections (end_date has passed)
    $today = date('Y-m-d');
    $sql = "SELECT id, title, start_date, end_date, status, created_at FROM elections WHERE end_date <= '$today' ORDER BY created_at DESC";
}

$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    exit();
}

$elections = [];
while ($row = mysqli_fetch_assoc($result)) {
    $elections[] = $row;
}

http_response_code(200);
echo json_encode([
    'success' => true,
    'data' => $elections,
    'count' => count($elections),
    'user_role' => $user_role
]);

mysqli_close($conn);
?>
