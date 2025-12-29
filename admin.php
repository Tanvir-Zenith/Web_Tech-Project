<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

include 'config.php';
$errors = [];
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_user'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $password, $role);
        if ($stmt->execute()) {
            $success = "User added.";
        }
        $stmt->close();
    } elseif (isset($_POST['update_role'])) {
        $user_id = $_POST['user_id'];
        $role = $_POST['role'];
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $role, $user_id);
        $stmt->execute();
        $stmt->close();
        $success = "Role updated.";
    } elseif (isset($_POST['delete_user']))

        } elseif (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        $success = "User deleted.";
    }
}

// Fetch all users for display
$result = $conn->query("SELECT id, username, email, role FROM users");
$users = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Admin Panel</h1>
    <?php if (!empty($errors)) { echo '<p style="color:red;">' . implode('<br>', $errors) . '</p>'; } ?>
    <?php if ($success) { echo '<p style="color:green;">' . $success . '</p>'; } ?>
    
    <h2>All Users</h2>
    <table border="1">
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr>
        <?php foreach ($users as $user) { ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['username']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo $user['role']; ?></td>
                <td>
                    <form action="admin.php" method="POST" style="display:inline;">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        // ... (rest of the file remains the same until the table and form)

                        <select name="role">
                            <option value="Admin" <?php if ($user['role'] == 'Admin') echo 'selected'; ?>>Admin</option>
                            <option value="Regular User" <?php if ($user['role'] == 'Regular User') echo 'selected'; ?>>Regular User</option>
                            <option value="Moderator" <?php if ($user['role'] == 'Moderator') echo 'selected'; ?>>Moderator</option>  <!-- New role -->
                            <option value="Guest" <?php if ($user['role'] == 'Guest') echo 'selected'; ?>>Guest</option>
                        </select>
                        <button type="submit" name="update_role">Update Role</button>
                    </form>
                    // ... (rest of the file)
    
    <h2>Add New User</h2>
    <form action="admin.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required><br>
        <label>Email:</label>
        <input type="email" name="email" required><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <label>Role:</label>
        <select name="role">
            <option value="Regular User">Regular User</option>
            <option value="Moderator">Moderator</option>  <!-- New role -->
            <option value="Admin">Admin</option>
            <option value="Guest">Guest</option>
        </select><br>
        <button type="submit" name="add_user">Add User</button>
    </form>
    
    // ... (rest of the file)
                        <button type="submit" name="update_role">Update Role</button>
                    </form>
                    <form action="admin.php" method="POST" style="display:inline;">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <button type="submit" name="delete_user" onclick="return confirm('Delete this user?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    
    <h2>Add New User</h2>
    <form action="admin.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required><br>
        <label>Email:</label>
        <input type="email" name="email" required><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <label>Role:</label>
        <select name="role">
            <option value="Regular User">Regular User</option>
            <option value="Admin">Admin</option>
            <option value="Guest">Guest</option>
        </select><br>
        <button type="submit" name="add_user">Add User</button>
    </form>
    
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>