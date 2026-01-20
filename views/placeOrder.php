<!DOCTYPE html>
<html>
<head><title>Place Order - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Place an Order</h1>
    <form action="?controller=order&action=placeOrder" method="POST">
        <label>Product: <select name="productId" required><?php foreach ($products as $product): ?><option value="<?php echo $product['id']; ?>"><?php echo $product['name']; ?> - $<?php echo $product['price']; ?></option><?php endforeach; ?></select></label>
        <label>Your Name: <input type="text" name="buyerName" required></label>
        <label>Your Email: <input type="email" name="buyerEmail" required></label>
        <label>Quantity: <input type="number" name="quantity" min="1" required></label>
        <button type="submit">Place Order</button>
    </form>
    <p><a href="?controller=auth&action=login">Login as Seller/Admin</a></p>
</body>
</html>