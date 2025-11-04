<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';

$sql = "SELECT o.id, u.username as customer, o.total_amount, o.status, o.date_added, p.username as processed_by FROM orders o JOIN users u ON o.created_by = u.id LEFT JOIN users p ON o.processed_by = p.id ORDER BY o.date_added DESC";
$result = $conn->query($sql);
?>

<h2>Manage Orders</h2>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Date</th>
            <th>Processed By</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['customer']); ?></td>
                    <td>₱<?php echo htmlspecialchars($row['total_amount']); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
                    <td><?php echo htmlspecialchars($row['date_added']); ?></td>
                    <td><?php echo htmlspecialchars($row['processed_by']); ?></td>
                    <td>
                        <?php if ($row['status'] === 'pending'): ?>
                            <a href="actions/update_order_status.php?id=<?php echo $row['id']; ?>&status=completed">Complete</a>
                            <a href="actions/update_order_status.php?id=<?php echo $row['id']; ?>&status=cancelled">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No orders found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
$conn->close();
include 'includes/footer.php';
?>
