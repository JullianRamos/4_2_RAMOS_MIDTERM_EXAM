<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';

$sql = "SELECT id, username, role, status, date_added FROM users WHERE role != 'superadmin'";
$result = $conn->query($sql);
?>

<h2>Manage Users</h2>

<?php
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'added') {
        echo '<p style="color: green;">User added successfully.</p>';
    } elseif ($_GET['success'] === 'toggled') {
        echo '<p style="color: green;">User status updated successfully.</p>';
    }
}
?>

<table>
    <thead>
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Date Added</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_added']); ?></td>
                    <td>
                        <a href="actions/toggle_user_status.php?id=<?php echo $row['id']; ?>">
                            <?php echo $row['status'] === 'active' ? 'Suspend' : 'Activate'; ?>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No users found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
$conn->close();
include 'includes/footer.php';
?>
