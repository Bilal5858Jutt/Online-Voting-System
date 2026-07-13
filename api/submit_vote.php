<?php
// Submit Vote API
// Insert a vote into the database with duplicate prevention
// Security: Only accessible to authenticated voters
// Prevents: SQL injection, duplicate votes, unauthorized access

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
    echo json_encode(['success' => false, 'message' => 'Access denied. Only voters can vote.']);
    exit;
}

// Validate required inputs
if (!isset($_POST['election_id']) || empty($_POST['election_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Election ID is required.']);
    exit;
}

if (!isset($_POST['candidate_id']) || empty($_POST['candidate_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Candidate ID is required.']);
    exit;
}

$election_id = (int)$_POST['election_id'];
$candidate_id = (int)$_POST['candidate_id'];
$user_id = $_SESSION['user_id'];

// Include database connection
require_once 'db.php';

try {
    // Validate that election exists and is active
    $election_check = "SELECT id FROM elections WHERE id = ? AND status = 'active'";
    $election_stmt = mysqli_prepare($conn, $election_check);
    
    if (!$election_stmt) {
        throw new Exception("Prepare failed: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($election_stmt, "i", $election_id);
    mysqli_stmt_execute($election_stmt);
    $election_result = mysqli_stmt_get_result($election_stmt);
    
    if (mysqli_num_rows($election_result) === 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid or inactive election.']);
        mysqli_stmt_close($election_stmt);
        exit;
    }
    mysqli_stmt_close($election_stmt);
    
    // Validate that candidate exists and belongs to the election
    $candidate_check = "SELECT id FROM candidates WHERE id = ? AND election_id = ?";
    $candidate_stmt = mysqli_prepare($conn, $candidate_check);
    
    if (!$candidate_stmt) {
        throw new Exception("Prepare failed: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($candidate_stmt, "ii", $candidate_id, $election_id);
    mysqli_stmt_execute($candidate_stmt);
    $candidate_result = mysqli_stmt_get_result($candidate_stmt);
    
    if (mysqli_num_rows($candidate_result) === 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid candidate for this election.']);
        mysqli_stmt_close($candidate_stmt);
        exit;
    }
    mysqli_stmt_close($candidate_stmt);
    
    // Check if user has already voted in this election
    $duplicate_check = "SELECT id FROM votes WHERE user_id = ? AND election_id = ?";
    $duplicate_stmt = mysqli_prepare($conn, $duplicate_check);
    
    if (!$duplicate_stmt) {
        throw new Exception("Prepare failed: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($duplicate_stmt, "ii", $user_id, $election_id);
    mysqli_stmt_execute($duplicate_stmt);
    $duplicate_result = mysqli_stmt_get_result($duplicate_stmt);
    
    if (mysqli_num_rows($duplicate_result) > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'You have already voted in this election.']);
        mysqli_stmt_close($duplicate_stmt);
        exit;
    }
    mysqli_stmt_close($duplicate_stmt);
    
    // Insert the vote
    $insert_sql = "INSERT INTO votes (user_id, election_id, candidate_id) VALUES (?, ?, ?)";
    $insert_stmt = mysqli_prepare($conn, $insert_sql);
    
    if (!$insert_stmt) {
        throw new Exception("Prepare failed: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($insert_stmt, "iii", $user_id, $election_id, $candidate_id);
    
    if (!mysqli_stmt_execute($insert_stmt)) {
        // Handle potential duplicate key error
        if (mysqli_stmt_errno($insert_stmt) == 1062) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'You have already voted in this election.']);
        } else {
            throw new Exception("Execute failed: " . mysqli_stmt_error($insert_stmt));
        }
    } else {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Vote submitted successfully!',
            'vote_id' => mysqli_insert_id($conn)
        ]);
    }
    
    mysqli_stmt_close($insert_stmt);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error submitting vote: ' . $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
