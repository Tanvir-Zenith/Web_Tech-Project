<!DOCTYPE html>
<html>
<head><title>Change Password - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Change Password</h1>
    <form action="?controller=user&action=changePassword" method="POST">
        <label>New Password: <input type="password" name="newPassword" required></label>
        <button type="submit">Change</button>
    </form>
</body>
</html>