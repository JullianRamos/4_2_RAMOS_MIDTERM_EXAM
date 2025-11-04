<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';
?>

<h2>Add New Product</h2>

<?php
if (isset($_GET['error'])) {
    echo '<p style="color: red;">Failed to add product. Please try again.</p>';
}
?>

<form action="actions/add_product.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="name">Product Name</label>
        <input type="text" id="name" name="name" required>
    </div>
    <div class="form-group">
        <label for="price">Price</label>
        <input type="number" step="0.01" id="price" name="price" required>
    </div>
    <div class="form-group">
        <label for="image">Product Image</label>
        <input type="file" id="image" name="image">
    </div>
    <button type="submit">Add Product</button>
</form>

<?php include 'includes/footer.php'; ?>
