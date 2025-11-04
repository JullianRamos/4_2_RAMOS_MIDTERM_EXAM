<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT id, total_amount, status, date_added FROM orders WHERE created_by = ? ORDER BY date_added DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>My Orders</h2>

<?php
if (isset($_GET['success']) && $_GET['success'] === 'order_placed') {
    echo '<p style="color: var(--secondary-accent); font-weight: bold;">Order placed successfully!</p>';
}
?>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>₱<?php echo htmlspecialchars($row['total_amount']); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
                    <td><?php echo htmlspecialchars($row['date_added']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">You have not placed any orders yet.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>
