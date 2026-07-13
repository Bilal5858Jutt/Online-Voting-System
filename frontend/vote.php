<!-- <?php
include "../API/check_auth.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vote</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Cast Your Vote</h2>
        <div id="message" style="margin: 10px 0; padding: 10px; text-align: center;"></div>
        <form id="voteForm">
            <div class="form-group">
                <label>
                    <input type="radio" name="candidate" value="1" required> Candidate A
                </label>
            </div>
            <div class="form-group">
                <label>
                    <input type="radio" name="candidate" value="2" required> Candidate B
                </label>
            </div>
            <div class="form-group">
                <label>
                    <input type="radio" name="candidate" value="3" required> Candidate C
                </label>
            </div>
            <button class="vote-btn" type="button" onclick="SubmitVote(event)">Submit Vote</button>
        </form>
        <a href="Dashboard.php" style="display: block; margin-top: 20px; text-align: center;">← Back to Dashboard</a>
    </div>

    <script>
        function SubmitVote(event) {
            event.preventDefault();
            
            const selectedCandidate = document.querySelector('input[name="candidate"]:checked');
            const messageDiv = document.getElementById('message');
            
            if (!selectedCandidate) {
                messageDiv.innerText = "Please select a candidate";
                messageDiv.style.color = "red";
                return;
            }
            
            let dataToSend = new FormData();
            dataToSend.append('candidate_id', selectedCandidate.value);
            
            fetch('../API/vote.php', {
                method: 'POST',
                body: dataToSend
            })
            .then(response => response.text())
            .then(data => {
                if (data === "success") {
                    messageDiv.innerText = "Vote submitted successfully!";
                    messageDiv.style.color = "green";
                    document.getElementById('voteForm').reset();
                    setTimeout(() => {
                        window.location.href = 'Dashboard.php';
                    }, 2000);
                } else {
                    messageDiv.innerText = data;
                    messageDiv.style.color = "red";
                }
            })
            .catch(error => {
                messageDiv.innerText = "Error: " + error;
                messageDiv.style.color = "red";
            });
        }
    </script>
</body>
</html> -->
