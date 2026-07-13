<?php
include "check_auth_admin.php";
include "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = trim($_POST['id'] ?? '');

// Validation
if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'Candidate ID is required']);
    exit();
}

// Validate that id is numeric
if (!is_numeric($id)) {
    echo json_encode(['success' => false, 'message' => 'Invalid candidate']);
    exit();
}

// Verify candidate exists
$verify_sql = "SELECT id FROM candidates WHERE id = " . intval($id);
$result = mysqli_query($conn, $verify_sql);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Candidate not found']);
    exit();
}

// Delete candidate
$sql = "DELETE FROM candidates WHERE id = " . intval($id);

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Candidate deleted successfully'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting candidate: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
