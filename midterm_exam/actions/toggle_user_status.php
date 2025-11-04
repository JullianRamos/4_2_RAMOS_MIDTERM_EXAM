<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../index.php');
    exit();
}

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Get current status
    $sql_select = "SELECT status FROM users WHERE id = ?";
    if ($stmt_select = $conn->prepare($sql_select)) {
        $stmt_select->bind_param('i', $user_id);
        $stmt_select->execute();
        $stmt_select->bind_result($current_status);
        $stmt_select->fetch();
        $stmt_select->close();

        $new_status = ($current_status === 'active') ? 'suspended' : 'active';

        // Update status
        $sql_update = "UPDATE users SET status = ? WHERE id = ?";
        if ($stmt_update = $conn->prepare($sql_update)) {
            $stmt_update->bind_param('si', $new_status, $user_id);
            $stmt_update->execute();
            $stmt_update->close();
        }
    }
    $conn->close();
}

header('Location: ../manage_users.php?success=toggled');
exit();
?>
