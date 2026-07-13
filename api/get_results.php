<?php
/**
 * Get Results API
 * Fetch vote count per candidate for a selected election
 * Accessible to authenticated users (admin + voters)
 */

header('Content-Type: application/json');
session_start();

// Check if user is authenticated
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please login.']);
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
    // Verify that the election exists
    $check_sql = "SELECT id, title, start_date, end_date, status FROM elections WHERE id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    
    if (!$check_stmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        exit;
    }
    
    mysqli_stmt_bind_param($check_stmt, "i", $election_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($check_result) === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Election not found.']);
        mysqli_stmt_close($check_stmt);
        exit;
    }
    
    $election = mysqli_fetch_assoc($check_result);
    mysqli_stmt_close($check_stmt);
    
    // Fetch all candidates for the election with vote counts
    // Use LEFT JOIN to include candidates with zero votes
    $results_sql = "SELECT 
                        c.id as candidate_id,
                        c.name as candidate_name,
                        c.party,
                        COUNT(v.id) as total_votes
                    FROM candidates c
                    LEFT JOIN votes v ON c.id = v.candidate_id AND v.election_id = ?
                    WHERE c.election_id = ?
                    GROUP BY c.id, c.name, c.party
                    ORDER BY total_votes DESC, c.name ASC";
    
    $results_stmt = mysqli_prepare($conn, $results_sql);
    
    if (!$results_stmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        exit;
    }
    
    mysqli_stmt_bind_param($results_stmt, "ii", $election_id, $election_id);
    mysqli_stmt_execute($results_stmt);
    $results = mysqli_stmt_get_result($results_stmt);
    
    $candidates = [];
    $total_votes = 0;
    
    while ($row = mysqli_fetch_assoc($results)) {
        $candidates[] = $row;
        $total_votes += (int)$row['total_votes'];
    }
    
    mysqli_stmt_close($results_stmt);
    
    // Determine winner
    $winner = null;
    $max_votes = 0;
    
    if (!empty($candidates)) {
        $winner = $candidates[0]; // First one is already sorted by votes DESC
        $max_votes = (int)$candidates[0]['total_votes'];
        $winner['is_winner'] = true;
        
        // Mark any others with same votes as potential co-winners
        foreach ($candidates as &$candidate) {
            if ((int)$candidate['total_votes'] === $max_votes && $candidate['candidate_id'] !== $winner['candidate_id']) {
                $candidate['is_co_winner'] = true;
            } else {
                $candidate['is_co_winner'] = false;
            }
            $candidate['is_winner'] = ($candidate['candidate_id'] === $winner['candidate_id']);
        }
    }
    
    echo json_encode([
        'success' => true,
        'election' => $election,
        'candidates' => $candidates,
        'total_votes' => $total_votes,
        'winner' => $winner ? [
            'name' => $winner['candidate_name'],
            'party' => $winner['party'],
            'votes' => (int)$winner['total_votes']
        ] : null
    ]);
    
    mysqli_close($conn);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
