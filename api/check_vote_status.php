<?php
// Check Vote Status API
// Check if user has already voted in a specific election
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
$user_id = $_SESSION['user_id'];

// Include database connection
require_once 'db.php';

try {
    // Check if user has already voted in this election
    $sql = "SELECT id FROM votes WHERE user_id = ? AND election_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $election_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $has_voted = (mysqli_num_rows($result) > 0);
    
    mysqli_stmt_close($stmt);
    
    echo json_encode([
        'success' => true,
        'has_voted' => $has_voted,
        'message' => $has_voted ? 'You have already voted in this election.' : 'You have not voted in this election yet.'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error checking vote status: ' . $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
