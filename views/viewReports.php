<!DOCTYPE html>
<html>
<head><title>View Reports - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Reports</h1>
    <p>Total Users: <?php echo $totalUsers; ?></p>
    <p>Total Orders: <?php echo $totalOrders; ?></p>
    <p>Total Revenue: $<?php echo $totalRevenue; ?> <!-- Calculate properly in controller if needed --></p>
    <!-- Add more logs/activity if desired -->
</body>
</html>