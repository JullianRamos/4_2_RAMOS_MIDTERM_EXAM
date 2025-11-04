<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $added_by = $_SESSION['user_id'];
    $image_path = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = 'uploads/' . basename($_FILES["image"]["name"]);
        }
    }

    $sql = "INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('sdsi', $name, $price, $image_path, $added_by);
        
        if ($stmt->execute()) {
            header('Location: ../manage_products.php?success=added');
        } else {
            header('Location: ../add_product.php?error=failed');
        }
        $stmt->close();
    }
    $conn->close();
}
?>
