<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';
?>

<h2>Add New Admin User</h2>

<form action="actions/add_user.php" method="POST">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
    </div>
        <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="admin">Admin (Cashier)</option>
            <option value="user">User</option>
        </select>
    </div>
    <button type="submit">Add User</button>
</form>

<?php include 'includes/footer.php'; ?>
