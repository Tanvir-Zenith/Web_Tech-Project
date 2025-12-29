<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';
$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        // PHP Validation
        if (empty($username) || empty($email)) {
            $errors[] = "Fields cannot be empty.";
        }
        if (empty($errors)) {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $email, $user_id);
            if ($stmt->execute()) {
                $success = "Profile updated.";
            }
            $stmt->close();
        }
    } elseif (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        // Fetch current password
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($hashed_password);
        $stmt->fetch();
        $stmt->close();
        if (password_verify($old_password, $hashed_password)) {
            $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $new_hashed, $user_id);
            $stmt->execute();
            $stmt->close();
            $success = "Password changed.";
        } else {
            $errors[] = "Old password incorrect.";
        }
    } elseif (isset($_POST['delete'])) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        session_destroy();
        header("Location: index.php");
        exit();
    }
}

// Fetch current profile
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="styles.css">
    <script src="validation.js"></script>
</head>
<body>
    <h1>Manage Profile</h1>
    <?php if (!empty($errors)) { echo '<p style="color:red;">' . implode('<br>', $errors) . '</p>'; } ?>
    <?php if ($success) { echo '<p style="color:green;">' . $success . '</p>'; } ?>
    
    <form action="profile.php" method="POST" onsubmit="return validateProfileForm()">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo $username; ?>" required><br>
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $email; ?>" required><br>
        <button type="submit" name="update">Update Profile</button>
    </form>
    
    <h2>Change Password</h2>
    <form action="profile.php" method="POST" onsubmit="return validatePasswordForm()">
        <label>Old Password:</label>
        <input type="password" name="old_password" required><br>
        <label>New Password:</label>
        <input type="password" name="new_password" required><br>
        <button type="submit" name="change_password">Change Password</button>
    </form>
    
    <form action="profile.php" method="POST">
        <button type="submit" name="delete" onclick="return confirm('Are you sure?')">Delete Account</button>
    </form>
    
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>