<?php
// Get Active Elections API
// Fetch all active elections for voters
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

// Include database connection
require_once 'db.php';

try {
    // Fetch all active elections (status = 'active')
    $sql = "SELECT id, title, start_date, end_date, status 
            FROM elections 
            WHERE status = 'active' 
            ORDER BY start_date DESC";
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        throw new Exception("Database query failed: " . mysqli_error($conn));
    }
    
    $elections = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $elections[] = [
            'id' => (int)$row['id'],
            'title' => $row['title'],
            'start_date' => $row['start_date'],
            'end_date' => $row['end_date'],
            'status' => $row['status']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $elections,
        'count' => count($elections)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching elections: ' . $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
