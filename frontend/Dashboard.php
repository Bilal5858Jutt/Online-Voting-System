<?php
include "../API/check_auth.php";



if (isset($_GET['action']) && $_GET['action'] === 'get_user_info') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'user_name' => htmlspecialchars($_SESSION['user_name']),
        'user_email' => htmlspecialchars($_SESSION['user_email']),
        'user_id' => $_SESSION['user_id']
    ]);
    exit();
}


?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dash-container { width: 800px; margin: 60px auto; animation: fadeIn 0.6s ease-in; }
        .nav { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; background: linear-gradient(135deg, #007BFF, #0056b3); padding: 20px; border-radius: 10px; color: white; }
        .nav h2 { margin: 0; }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .user-info { font-size: 14px; }
        .nav a, .nav button { text-decoration:none; margin:0 10px; color:#fff; transition: opacity 0.3s; border: none; background: none; cursor: pointer; font-size: 16px; }
        .nav a:hover, .nav button:hover { opacity: 0.7; }
        .cards { display:grid; grid-template-columns: repeat(3, 1fr); gap:15px; }
        .card { background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); text-align:center; transition: all 0.3s ease; cursor: pointer; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); background: linear-gradient(135deg, #f0f8ff, #e6f2ff); }
        .card h3 { margin: 0; color: #007BFF; }
        .card p { font-size: 2.5em; font-weight: bold; margin: 10px 0 0 0; color: #333; }
        .stat-value { display: inline-block; min-width: 80px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <div class="dash-container">
        <div class="nav">
            <h2>Admin Dashboard</h2>
            <div class="nav-right">
                <div class="user-info">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                </div>
                <button onclick="Logout()" style="background: rgba(255, 255, 255, 0.2); border: 1px solid white; padding: 8px 16px; border-radius: 5px;">Logout</button>
            </div>
        </div>

        <div class="cards">
            <div class="card" onclick="window.location.href='elections.html'" style="cursor: pointer;">
                <h3>Total Elections</h3>
                <p class="stat-value" id="electionCount">-</p>
            </div>
            <div class="card" onclick="window.location.href='vote.html'" style="cursor: pointer;">
                <h3>Total Votes</h3>
                <p class="stat-value" id="voteCount">-</p>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p class="stat-value" id="userCount">-</p>
            </div>
        </div>

        <div style="margin-top:30px; display:flex; justify-content:center; gap:15px; flex-wrap:wrap;">
            <a href="elections.html"><button class="login-btn" style="font-size: 14px; padding: 12px 25px; background: linear-gradient(135deg, #28a745, #1e7e34); border: none; color: white; border-radius: 5px; cursor: pointer; transition: all 0.3s;">Manage Elections</button></a>
            <a href="vote.html"><button class="login-btn" style="font-size: 14px; padding: 12px 25px; background: linear-gradient(135deg, #007BFF, #0056b3); border: none; color: white; border-radius: 5px; cursor: pointer; transition: all 0.3s;">Go to Voting</button></a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            loadDashboardStats();
        });

        function loadDashboardStats() {
            // Load elections count
            fetch('../API/get_elections.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        animateCounter('electionCount', data.count || 0);
                    } else {
                        document.getElementById('electionCount').textContent = '0';
                    }
                })
                .catch(error => {
                    console.error('Error loading elections:', error);
                    document.getElementById('electionCount').textContent = '0';
                });

            // Load votes count (if get_votes API exists)
            fetch('../API/get_votes.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        animateCounter('voteCount', data.count || 0);
                    } else {
                        document.getElementById('voteCount').textContent = '0';
                    }
                })
                .catch(error => {
                    console.error('Error loading votes:', error);
                    document.getElementById('voteCount').textContent = '0';
                });

            // Placeholder for users count
            document.getElementById('userCount').textContent = '?';
        }

        function animateCounter(elementId, finalValue, duration = 1000) {
            const element = document.getElementById(elementId);
            const startTime = Date.now();
            
            function updateCount() {
                const elapsed = Date.now() - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const currentValue = Math.floor(finalValue * progress);
                element.textContent = currentValue;
                
                if (progress < 1) {
                    requestAnimationFrame(updateCount);
                }
            }
            updateCount();
        }

        function Logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '../API/logout.php';
            }
        }
    </script>
</body>
</html>
