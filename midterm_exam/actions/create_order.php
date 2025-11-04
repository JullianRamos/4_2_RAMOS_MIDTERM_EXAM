<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_data'])) {
    $cart_data = json_decode($_POST['cart_data'], true);

    if (json_last_error() === JSON_ERROR_NONE && !empty($cart_data)) {
        $conn->begin_transaction();

        try {
            $total_amount = 0;
            foreach ($cart_data as $item) {
                $total_amount += $item['price'] * $item['quantity'];
            }

            $sql_order = "INSERT INTO orders (total_amount, created_by) VALUES (?, ?)";
            $stmt_order = $conn->prepare($sql_order);
            $stmt_order->bind_param('di', $total_amount, $_SESSION['user_id']);
            $stmt_order->execute();
            $order_id = $stmt_order->insert_id;
            $stmt_order->close();

            $sql_items = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt_items = $conn->prepare($sql_items);

            foreach ($cart_data as $item) {
                $stmt_items->bind_param('iiid', $order_id, $item['id'], $item['quantity'], $item['price']);
                $stmt_items->execute();
            }
            $stmt_items->close();

            $conn->commit();

            if ($_SESSION['role'] === 'user') {
                header('Location: ../my_orders.php?success=order_placed');
            } else {
                header('Location: ../reports.php?success=order_placed');
            }
            exit();

        } catch (Exception $e) {
            $conn->rollback();
            if ($_SESSION['role'] === 'user') {
                header('Location: ../shop.php?error=order_failed');
            } else {
                header('Location: ../pos.php?error=order_failed');
            }
            exit();
        }
    }
}

if (isset($_SESSION['role']) && $_SESSION['role'] === 'user') {
    header('Location: ../shop.php');
} else {
    header('Location: ../pos.php');
}
exit();
?>
