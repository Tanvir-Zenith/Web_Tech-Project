<!DOCTYPE html>
<html>
<head><title>Manage Categories - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Manage Categories</h1>
    <form action="?controller=category&action=manageCategories" method="POST">
        <label>Name: <input type="text" name="name" required></label>
        <button type="submit">Add Category</button>
    </form>
    <ul><?php foreach ($categories as $cat): ?><li><?php echo $cat['name']; ?></li><?php endforeach; ?></ul>
</body>
</html>