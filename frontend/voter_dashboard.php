<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

// If admin, redirect to admin dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

include "api/db.php";

// Get all active elections
$sql = "SELECT id, title, start_date, end_date, status FROM elections WHERE status = 'active' ORDER BY start_date DESC";
$result = mysqli_query($conn, $sql);
$elections = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $elections[] = $row;
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Voter Dashboard - Voting System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .navbar {
            background-color: #27ae60;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            margin: 0;
            font-size: 24px;
        }
        
        .navbar-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .navbar a:hover {
            background-color: #229954;
        }
        
        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: #c0392b;
        }
        
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .welcome-section h2 {
            margin-top: 0;
            color: #27ae60;
        }
        
        .elections-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .elections-section h3 {
            color: #27ae60;
            margin-top: 0;
        }
        
        .election-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .election-item {
            border: 1px solid #ecf0f1;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 4px;
            transition: box-shadow 0.3s;
        }
        
        .election-item:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .election-item h4 {
            margin: 0 0 10px 0;
            color: #2c3e50;
            font-size: 18px;
        }
        
        .election-details {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 15px;
        }
        
        .election-details span {
            margin-right: 20px;
        }
        
        .vote-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        
        .vote-btn:hover {
            background-color: #229954;
        }
        
        .no-elections {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        
        .user-info {
            font-size: 14px;
            color: #bdc3c7;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <h1>🗳️ Voter Dashboard</h1>
        <div class="navbar-right">
            <div class="user-info">
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Voter'); ?>
            </div>
            <button class="logout-btn" onclick="Logout()">Logout</button>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h2>Welcome to the Voting System!</h2>
            <p>Below are the active elections you can participate in. Select an election to cast your vote.</p>
        </div>

        <!-- Elections Section -->
        <div class="elections-section">
            <h3>📋 Active Elections</h3>
            
            <?php if (count($elections) > 0): ?>
                <ul class="election-list">
                    <?php foreach ($elections as $election): ?>
                        <li class="election-item">
                            <h4><?php echo htmlspecialchars($election['title']); ?></h4>
                            <div class="election-details">
                                <span>📅 Starts: <?php echo date('M d, Y', strtotime($election['start_date'])); ?></span>
                                <span>⏰ Ends: <?php echo date('M d, Y', strtotime($election['end_date'])); ?></span>
                            </div>
                            <a href="vote.html?election_id=<?php echo $election['id']; ?>" class="vote-btn">Vote Now →</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-elections">
                    <p>No active elections at the moment.</p>
                    <p>Please check back later!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function Logout() {
            if (confirm('Are you sure you want to logout?')) {
                fetch('../api/logout.php', { method: 'POST' })
                    .then(() => {
                        window.location.href = 'index.html';
                    });
            }
        }
    </script>
</body>
</html>
