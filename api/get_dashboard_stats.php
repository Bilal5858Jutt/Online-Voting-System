<?php
include "check_auth.php";
include "db.php";

header('Content-Type: application/json');

$userCount = 0;
$electionCount = 0;
$candidateCount = 0;

// Get user count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $userCount = $row['count'];
}

// Get election count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM elections");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $electionCount = $row['count'];
}

// Get candidate count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM candidates");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $candidateCount = $row['count'];
}

echo json_encode([
    'success' => true,
    'userCount' => (int)$userCount,
    'electionCount' => (int)$electionCount,
    'candidateCount' => (int)$candidateCount
]);

mysqli_close($conn);
?>
