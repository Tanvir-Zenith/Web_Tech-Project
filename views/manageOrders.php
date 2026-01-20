<!DOCTYPE html>
<html>
<head><title>Manage Orders - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Manage Orders</h1>
    <table>
        <tr><th>Order ID</th><th>Buyer</th><th>Product</th><th>Quantity</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo $order['buyer_name']; ?> (<?php echo $order['buyer_email']; ?>)</td>
                <td><?php echo $order['product_id']; ?> <!-- You can join with products table for name --></td>
                <td><?php echo $order['quantity']; ?></td>
                <td><?php echo $order['status']; ?></td>
                <td>
                    <form action="?controller=order&action=manageOrders" method="POST" style="display:inline;">
                        <input type="hidden" name="orderId" value="<?php echo $order['id']; ?>">
                        <select name="status">
                            <option value="accepted">Accept</option>
                            <option value="packed">Pack</option>
                            <option value="shipped">Ship</option>
                            <option value="delivered">Deliver</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>