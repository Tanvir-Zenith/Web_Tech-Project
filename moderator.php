<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Moderator') {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Fetch all users (read-only for Moderators)
$result = $conn->query("SELECT id, username, email, role FROM users");
$users = $result->fetch_all(MYSQLI_ASSOC);

// Fetch all feedback
$feedback_result = $conn->query("SELECT f.message, u.username, f.submitted_at FROM feedback f JOIN users u ON f.user_id = u.id");
$feedbacks = $feedback_result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moderator Panel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Moderator Panel</h1>
    <p>As a Moderator, you can view user profiles and feedback.</p>
    
    <h2>All Users (Read-Only)</h2>
    <table border="1">
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>
        <?php foreach ($users as $user) { ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['username']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo $user['role']; ?></td>
            </tr>
        <?php } ?>
    </table>
    
    <h2>All Feedback</h2>
    <table border="1">
        <tr><th>User</th><th>Message</th><th>Submitted At</th></tr>
        <?php foreach ($feedbacks as $fb) { ?>
            <tr>
                <td><?php echo $fb['username']; ?></td>
                <td><?php echo $fb['message']; ?></td>
                <td><?php echo $fb['submitted_at']; ?></td>
            </tr>
        <?php } ?>
    </table>
    
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>