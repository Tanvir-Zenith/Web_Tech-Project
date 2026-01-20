<!DOCTYPE html>
<html>
<head><title>Register - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Register</h1>
    <form id="registerForm" action="?controller=auth&action=register" method="POST" onsubmit="return validateRegisterForm()">
        <label>Username: <input type="text" name="username" required></label>
        <label>Email: <input type="email" name="email" required></label>
        <label>Password: <input type="password" name="password" required></label>
        <label>Role: <select name="role"><option value="seller">Seller</option></select></label>
        <button type="submit">Register</button>
    </form>
    <script src="../assets/js/script.js"></script>
</body>
</html>