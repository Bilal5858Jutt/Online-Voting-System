<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Unauthorized";
    exit();
}

$candidate_id = isset($_POST['candidate_id']) ? intval($_POST['candidate_id']) : 0;
$user_id = $_SESSION['user_id'];

if ($candidate_id <= 0) {
    echo "Invalid candidate";
    exit();
}

// Check if user has already voted (optional)
$checkSQL = "SELECT id FROM votes WHERE user_id = $user_id";
$checkResult = mysqli_query($conn, $checkSQL);

if (mysqli_num_rows($checkResult) > 0) {
    echo "You have already voted";
    exit();
}

// Record the vote
$sql = "INSERT INTO votes (user_id, candidate_id, vote_time) VALUES ($user_id, $candidate_id, NOW())";

if (mysqli_query($conn, $sql)) {
    echo "success";
} else {
    echo "Database error";
}
?>