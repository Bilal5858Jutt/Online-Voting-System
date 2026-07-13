<?php
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Voter trying to access admin dashboard - redirect to voter dashboard
    header("Location: voter_dashboard.php");
    exit();
}

include "api/db.php";

// Get dashboard statistics
$userCountSql = "SELECT COUNT(*) as total FROM users";
$userResult = mysqli_query($conn, $userCountSql);
$userCount = mysqli_fetch_assoc($userResult)['total'] ?? 0;

$electionCountSql = "SELECT COUNT(*) as total FROM elections";
$electionResult = mysqli_query($conn, $electionCountSql);
$electionCount = mysqli_fetch_assoc($electionResult)['total'] ?? 0;

$activeElectionsSql = "SELECT COUNT(*) as total FROM elections WHERE status = 'active'";
$activeResult = mysqli_query($conn, $activeElectionsSql);
$activeElections = mysqli_fetch_assoc($activeResult)['total'] ?? 0;

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Voting System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .navbar {
            background-color: #2c3e50;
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
            background-color: #34495e;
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
            max-width: 1200px;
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
            color: #2c3e50;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 5px solid #3498db;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .stat-card h3 {
            color: #7f8c8d;
            margin: 0 0 10px 0;
            font-size: 13px;
            text-transform: uppercase;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .stat-card.green { border-left-color: #2ecc71; }
        .stat-card.orange { border-left-color: #f39c12; }
        .stat-card.red { border-left-color: #e74c3c; }
        
        .actions-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .actions-section h3 {
            color: #2c3e50;
            margin-top: 0;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .action-btn {
            display: block;
            padding: 15px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .action-btn:hover {
            background-color: #2980b9;
        }
        
        .action-btn.success {
            background-color: #2ecc71;
        }
        
        .action-btn.success:hover {
            background-color: #27ae60;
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
        <h1>🗳️ Admin Dashboard</h1>
        <div class="navbar-right">
            <div class="user-info">
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>
            </div>
            <a href="elections.html">Manage Elections</a>
            <button class="logout-btn" onclick="Logout()">Logout</button>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h2>Admin Control Panel</h2>
            <p>Welcome to the admin dashboard. You can manage elections, view statistics, and control the voting system from here.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="number"><?php echo $userCount; ?></div>
            </div>
            <div class="stat-card green">
                <h3>Total Elections</h3>
                <div class="number"><?php echo $electionCount; ?></div>
            </div>
            <div class="stat-card orange">
                <h3>Active Elections</h3>
                <div class="number"><?php echo $activeElections; ?></div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="actions-section">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="elections.html" class="action-btn success">📋 Manage Elections</a>
                <button class="action-btn" onclick="alert('Coming soon!')">📊 View Results</button>
            </div>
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
