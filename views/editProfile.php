<!DOCTYPE html>
<html>
<head><title>Edit Profile - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Edit Profile</h1>
    <form action="?controller=user&action=editProfile" method="POST">
        <label>Username: <input type="text" name="username" value="<?php echo $_SESSION['user']['username']; ?>" required></label>
        <label>Email: <input type="email" name="email" value="<?php echo $_SESSION['user']['email']; ?>" required></label>
        <button type="submit">Update</button>
    </form>
</body>
</html>