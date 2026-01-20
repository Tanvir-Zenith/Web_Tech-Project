<!DOCTYPE html>
<html>
<head>
    <title>Login - UniMart</title>
    <link rel="stylesheet" href="/UniMart/assets/css/style.css">
</head>
<body>
    <h1>Login to UniMart</h1>
    <form id="loginForm" action="?controller=auth&action=login" method="POST">
        <label>Username: <input type="text" name="username" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="?controller=auth&action=register">Register</a></p>
    <script src="../assets/js/script.js"></script>
</body>
</html>