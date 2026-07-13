<?php
include "check_auth_admin.php";
include "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

// Validation
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid election ID']);
    exit();
}

// Check if election exists
$check_sql = "SELECT id FROM elections WHERE id = $id";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Election not found']);
    exit();
}

// Direct query without prepared statement
$sql = "DELETE FROM elections WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Election deleted successfully',
        'id' => $id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting election: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
