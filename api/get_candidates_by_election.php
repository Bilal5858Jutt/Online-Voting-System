<?php
// Get Candidates by Election API
// Fetch all candidates for a selected election
// Security: Only accessible to authenticated voters

header('Content-Type: application/json');
session_start();

// Check if user is authenticated
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login.']);
    exit;
}

// Check if user is a voter (not admin)
if ($_SESSION['role'] != 'voter') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied. Only voters can access this.']);
    exit;
}

// Validate election_id input
if (!isset($_POST['election_id']) || empty($_POST['election_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Election ID is required.']);
    exit;
}

$election_id = (int)$_POST['election_id'];

// Include database connection
require_once 'db.php';

try {
    // First, verify that the election exists and is active
    $check_sql = "SELECT id FROM elections WHERE id = ? AND status = 'active'";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "i", $election_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($check_result) === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Election not found or inactive.']);
        exit;
    }
    mysqli_stmt_close($check_stmt);
    
    // Fetch all candidates for the election
    $sql = "SELECT id, name, party FROM candidates WHERE election_id = ? ORDER BY name ASC";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "i", $election_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $candidates = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $candidates[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'party' => $row['party']
        ];
    }
    
    mysqli_stmt_close($stmt);
    
    echo json_encode([
        'success' => true,
        'data' => $candidates,
        'count' => count($candidates)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching candidates: ' . $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
