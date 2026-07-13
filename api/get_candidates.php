<?php
include "check_auth_admin.php";
include "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$election_id = isset($_GET['election_id']) ? intval($_GET['election_id']) : null;

// Build query with optional election_id filter
if ($election_id) {
    $sql = "SELECT c.id, c.name, c.party, c.election_id, e.title as election_title, c.created_at 
            FROM candidates c
            JOIN elections e ON c.election_id = e.id
            WHERE c.election_id = $election_id
            ORDER BY c.created_at DESC";
} else {
    $sql = "SELECT c.id, c.name, c.party, c.election_id, e.title as election_title, c.created_at 
            FROM candidates c
            JOIN elections e ON c.election_id = e.id
            ORDER BY c.created_at DESC";
}

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode(['success' => false, 'message' => 'Error fetching candidates: ' . mysqli_error($conn)]);
    exit();
}

$candidates = [];
while ($row = mysqli_fetch_assoc($result)) {
    $candidates[] = $row;
}

echo json_encode([
    'success' => true,
    'data' => $candidates
]);

mysqli_close($conn);
?>
