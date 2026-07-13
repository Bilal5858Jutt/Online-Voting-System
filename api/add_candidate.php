<?php
include "check_auth_admin.php";
include "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$name = trim($_POST['name'] ?? '');
$party = trim($_POST['party'] ?? '');
$election_id = trim($_POST['election_id'] ?? '');

// Validation
if (empty($name) || empty($party) || empty($election_id)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Validate that election_id is numeric
if (!is_numeric($election_id)) {
    echo json_encode(['success' => false, 'message' => 'Invalid election']);
    exit();
}

// Verify election exists
$verify_sql = "SELECT id FROM elections WHERE id = " . intval($election_id);
$result = mysqli_query($conn, $verify_sql);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Election not found']);
    exit();
}

// Escape input for SQL safety
$name = mysqli_real_escape_string($conn, $name);
$party = mysqli_real_escape_string($conn, $party);

// Insert candidate
$sql = "INSERT INTO candidates (name, party, election_id) VALUES ('$name', '$party', " . intval($election_id) . ")";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Candidate added successfully',
        'id' => mysqli_insert_id($conn)
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error adding candidate: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
