<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'config.php';  // Include database connection

$errors = [];  // Array to store errors

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // PHP Validation (server-side)
    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Check if username or email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "Username or email already exists.";
    }
    $stmt->close();

    if (empty($errors)) {
        // Hash password and insert user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = $_POST['role'];  // Default role
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);
        if ($stmt->execute()) {
            header("Location: login.php?success=1");  // Redirect to login
            exit();
        } else {
            $errors[] = "Registration failed.";
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="styles.css">
    <script src="validation.js"></script>
</head>
<body>
    <h1>Register</h1>
    <?php if (!empty($errors)) { echo '<p style="color:red;">' . implode('<br>', $errors) . '</p>'; } ?>
    <form id="registerForm" action="register.php" method="POST" onsubmit="return validateRegisterForm()">
        <label>Username:</label>
        <input type="text" name="username" required><br>
        <label>Email:</label>
        <input type="email" name="email" required><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required><br>
        <label>Role:</label>  <!-- New dropdown for role selection -->
        <select name="role" required>
            <option value="Regular User">Regular User</option>
            <option value="Moderator">Moderator</option>  <!-- New role option -->
            <option value="Guest">Guest</option>
        </select><br>
        <button type="submit">Register</button>
    </form>
    <a href="index.php">Back to Home</a>
</body>
</html>