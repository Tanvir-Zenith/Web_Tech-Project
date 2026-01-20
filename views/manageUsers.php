<!DOCTYPE html>
<html>
<head><title>Manage Users - UniMart</title>
<link rel="stylesheet" href="/UniMart/assets/css/style.css">
<body>
    <h1>Manage Users</h1>
    <table>
        <tr><th>ID</th><th>Username</th><th>Role</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['username']; ?></td>
                <td><?php echo $user['role']; ?></td>
                <td><?php echo $user['status']; ?></td>
                <td>
                    <form action="?controller=user&action=manageUsers" method="POST" style="display:inline;">
                        <input type="hidden" name="userId" value="<?php echo $user['id']; ?>">
                        <input type="hidden" name="status" value="<?php echo $user['status'] == 'active' ? 'banned' : 'active'; ?>">
                        <button type="submit"><?php echo $user['status'] == 'active' ? 'Ban' : 'Unban'; ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>