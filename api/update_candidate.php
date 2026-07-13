<?php
include "check_auth_admin.php";
include "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$id = trim($_POST['id'] ?? '');
$name = trim($_POST['name'] ?? '');
$party = trim($_POST['party'] ?? '');
$election_id = trim($_POST['election_id'] ?? '');

// Validation
if (empty($id) || empty($name) || empty($party) || empty($election_id)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Validate that id and election_id are numeric
if (!is_numeric($id) || !is_numeric($election_id)) {
    echo json_encode(['success' => false, 'message' => 'Invalid candidate or election']);
    exit();
}

// Verify candidate exists
$verify_sql = "SELECT id FROM candidates WHERE id = " . intval($id);
$result = mysqli_query($conn, $verify_sql);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Candidate not found']);
    exit();
}

// Verify election exists
$verify_election_sql = "SELECT id FROM elections WHERE id = " . intval($election_id);
$result = mysqli_query($conn, $verify_election_sql);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Election not found']);
    exit();
}

// Escape input for SQL safety
$name = mysqli_real_escape_string($conn, $name);
$party = mysqli_real_escape_string($conn, $party);

// Update candidate
$sql = "UPDATE candidates SET name = '$name', party = '$party', election_id = " . intval($election_id) . " WHERE id = " . intval($id);

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Candidate updated successfully'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating candidate: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
