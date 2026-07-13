<?php
/**
 * Get All Results API
 * List all elections with total votes and basic statistics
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

// Include database connection
require_once 'db.php';

try {
    // Fetch all elections with vote statistics
    $sql = "SELECT 
                e.id,
                e.title,
                e.start_date,
                e.end_date,
                e.status,
                COUNT(DISTINCT v.id) as total_votes,
                COUNT(DISTINCT c.id) as total_candidates,
                e.created_at
            FROM elections e
            LEFT JOIN votes v ON e.id = v.election_id
            LEFT JOIN candidates c ON e.id = c.election_id
            GROUP BY e.id, e.title, e.start_date, e.end_date, e.status, e.created_at
            ORDER BY e.created_at DESC";
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        exit;
    }
    
    $elections = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $elections[] = [
            'id' => (int)$row['id'],
            'title' => $row['title'],
            'start_date' => $row['start_date'],
            'end_date' => $row['end_date'],
            'status' => $row['status'],
            'total_votes' => (int)$row['total_votes'],
            'total_candidates' => (int)$row['total_candidates'],
            'created_at' => $row['created_at']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $elections,
        'count' => count($elections)
    ]);
    
    mysqli_close($conn);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
