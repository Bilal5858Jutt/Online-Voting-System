<?php
include "check_auth_admin.php";
include "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$title = trim($_POST['title'] ?? '');
$start_date = trim($_POST['start_date'] ?? '');
$end_date = trim($_POST['end_date'] ?? '');
$status = trim($_POST['status'] ?? 'inactive');

// Validation
if (empty($title) || empty($start_date) || empty($end_date)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Validate dates
if (strtotime($start_date) > strtotime($end_date)) {
    echo json_encode(['success' => false, 'message' => 'Start date must be before end date']);
    exit();
}

// Escape input for SQL safety
$title = mysqli_real_escape_string($conn, $title);
$start_date = mysqli_real_escape_string($conn, $start_date);
$end_date = mysqli_real_escape_string($conn, $end_date);
$status = mysqli_real_escape_string($conn, $status);

// Direct query without prepared statement
$sql = "INSERT INTO elections (title, start_date, end_date, status) VALUES ('$title', '$start_date', '$end_date', '$status')";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Election added successfully',
        'id' => mysqli_insert_id($conn)
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error adding election: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
