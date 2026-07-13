<?php
/**
 * Debug: Check Elections
 * Helps diagnose why elections aren't loading
 */

header('Content-Type: application/json');
session_start();

// Check session
$session_valid = isset($_SESSION['user_id']);

// Try database connection
include "db.php";

$db_connected = mysqli_ping($conn);

// Try to get elections
$elections_data = [];
$query_error = null;

if ($db_connected) {
    $sql = "SELECT id, title, start_date, end_date, status, created_at FROM elections ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        $query_error = mysqli_error($conn);
    } else {
        while ($row = mysqli_fetch_assoc($result)) {
            $elections_data[] = $row;
        }
    }
}

echo json_encode([
    'debug' => true,
    'session_valid' => $session_valid,
    'session_user_id' => $session_valid ? $_SESSION['user_id'] : null,
    'db_connected' => $db_connected,
    'query_error' => $query_error,
    'elections_count' => count($elections_data),
    'elections' => $elections_data
]);

mysqli_close($conn);
?>
