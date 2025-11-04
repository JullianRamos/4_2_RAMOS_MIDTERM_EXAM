<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header('Location: ../index.php');
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $order_id = $_GET['id'];
    $new_status = $_GET['status'];
    $processed_by = $_SESSION['user_id'];

    if (in_array($new_status, ['completed', 'cancelled'])) {
        $sql = "UPDATE orders SET status = ?, processed_by = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param('sii', $new_status, $processed_by, $order_id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

$conn->close();
header('Location: ../manage_orders.php');
exit();
?>
