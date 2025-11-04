<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';

$sql = "SELECT p.id, p.name, p.price, p.image, u.username as added_by, p.date_added FROM products p JOIN users u ON p.added_by = u.id ORDER BY p.date_added DESC";
$result = $conn->query($sql);
?>

<h2>Manage Products</h2>

<?php
if (isset($_GET['success']) && $_GET['success'] === 'added') {
    echo '<p style="color: green;">Product added successfully.</p>';
}
?>

<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Added By</th>
            <th>Date Added</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" width="50">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>₱<?php echo htmlspecialchars($row['price']); ?></td>
                    <td><?php echo htmlspecialchars($row['added_by']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_added']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No products found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
$conn->close();
include 'includes/footer.php';
?>
