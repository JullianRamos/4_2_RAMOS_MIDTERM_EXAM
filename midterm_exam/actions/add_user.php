<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('sss', $username, $password, $role);
        
        if ($stmt->execute()) {
            header('Location: ../manage_users.php?success=added');
        } else {
            header('Location: ../add_user.php?error=failed');
        }
        $stmt->close();
    }
    $conn->close();
}
?>
