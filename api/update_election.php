<?php
include "check_auth_admin.php";
include "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$title = trim($_POST['title'] ?? '');
$start_date = trim($_POST['start_date'] ?? '');
$end_date = trim($_POST['end_date'] ?? '');
$status = trim($_POST['status'] ?? 'inactive');

// Validation
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid election ID']);
    exit();
}

if (empty($title) || empty($start_date) || empty($end_date)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Validate dates
if (strtotime($start_date) > strtotime($end_date)) {
    echo json_encode(['success' => false, 'message' => 'Start date must be before end date']);
    exit();
}

// Check if election exists
$check_sql = "SELECT id FROM elections WHERE id = $id";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Election not found']);
    exit();
}

// Escape input for SQL safety
$title = mysqli_real_escape_string($conn, $title);
$start_date = mysqli_real_escape_string($conn, $start_date);
$end_date = mysqli_real_escape_string($conn, $end_date);
$status = mysqli_real_escape_string($conn, $status);

// Direct query without prepared statement
$sql = "UPDATE elections SET title = '$title', start_date = '$start_date', end_date = '$end_date', status = '$status' WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Election updated successfully',
        'id' => $id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating election: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
