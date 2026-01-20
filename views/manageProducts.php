<!DOCTYPE html>
<html>
<head><title>Manage Products - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Manage Products</h1>
    <form action="?controller=product&action=manageProducts" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="add" value="1">
        <label>Name: <input type="text" name="name" required></label>
        <label>Description: <textarea name="description"></textarea></label>
        <label>Price: <input type="number" name="price" step="0.01" required></label>
        <label>Stock: <input type="number" name="stock" required></label>
        <label>Image: <input type="file" name="image"></label>
        <label>Category: <select name="categoryId" required><?php foreach ($categories as $cat): ?><option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option><?php endforeach; ?></select></label>
        <button type="submit">Add Product</button>
    </form>
    <table>
        <tr><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo $product['price']; ?></td>
                <td><?php echo $product['stock']; ?></td>
                <td>
                    <form action="?controller=product&action=manageProducts" method="POST" style="display:inline;">
                        <input type="hidden" name="edit" value="1">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                        <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
                        <textarea name="description"><?php echo $product['description']; ?></textarea>
                        <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" required>
                        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
                        <select name="categoryId" required><?php foreach ($categories as $cat): ?><option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $product['category_id']) echo 'selected'; ?>><?php echo $cat['name']; ?></option><?php endforeach; ?></select>
                        <button type="submit">Edit</button>
                    </form>
                    <form action="?controller=product&action=manageProducts" method="POST" style="display:inline;">
                        <input type="hidden" name="delete" value="1">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                        <button type="submit" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>