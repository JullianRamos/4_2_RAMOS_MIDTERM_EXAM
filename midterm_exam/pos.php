<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';

$sql = "SELECT id, name, price, image FROM products ORDER BY name ASC";
$result = $conn->query($sql);
?>

<h2>Point of Sale</h2>

<div class="pos-container">
    <div class="product-list">
        <h3>Products</h3>
        <div class="products">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="product-item" data-id="<?php echo $row['id']; ?>" data-name="<?php echo htmlspecialchars($row['name']); ?>" data-price="<?php echo $row['price']; ?>">
                        <?php if ($row['image']): ?>
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php endif; ?>
                        <p><?php echo htmlspecialchars($row['name']); ?></p>
                        <span>₱<?php echo htmlspecialchars($row['price']); ?></span>
                        <button class="add-to-cart">Add</button>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No products available.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="cart">
        <h3>Order</h3>
        <form action="actions/create_order.php" method="POST">
            <div id="cart-items"></div>
            <div class="total-section">
                <strong>Total: ₱<span id="cart-total">0.00</span></strong>
            </div>
            <input type="hidden" name="cart_data" id="cart_data">
            <button type="submit" id="place-order-btn" disabled>Place Order</button>
        </form>
    </div>
</div>

<script src="js/pos.js"></script>

<?php
$conn->close();
include 'includes/footer.php';
?>
