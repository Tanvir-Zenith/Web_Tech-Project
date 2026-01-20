<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - UniMart</title>
     <link rel="stylesheet" href="/UniMart/assets/css/style.css">
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['user']['username']; ?> (<?php echo $_SESSION['user']['role']; ?>)</h1>
    <a href="?controller=auth&action=logout">Logout</a>
    
    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
        <h2>Admin Features</h2>
        <a href="?controller=user&action=manageUsers">Manage Users</a> |
        <a href="?controller=category&action=manageCategories">Manage Categories</a> |
        <a href="?controller=report&action=viewReports">View Reports</a>
    <?php elseif ($_SESSION['user']['role'] == 'seller'): ?>
        <h2>Seller Features</h2>
        <a href="?controller=product&action=manageProducts">Manage Products</a> |
        <a href="?controller=order&action=manageOrders">Manage Orders</a> |
        <a href="?controller=report&action=viewSales">View Sales Summary</a>
    <?php endif; ?>
    
    <h2>Account Management</h2>
    <a href="?controller=user&action=editProfile">Edit Profile</a> |
    <a href="?controller=user&action=changePassword">Change Password</a>
</body>
</html>