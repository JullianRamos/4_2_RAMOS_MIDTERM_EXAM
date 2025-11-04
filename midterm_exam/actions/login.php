<?php

session_start();
include '../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

        $sql = "SELECT id, username, password, role, status FROM users WHERE username = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $db_username, $db_password, $role, $status);
            $stmt->fetch();

            if (password_verify($password, $db_password)) {
                if ($status === 'active') {
                    $_SESSION['user_id'] = $id;
                    $_SESSION['username'] = $db_username;
                    $_SESSION['role'] = $role;
                    header('Location: ../dashboard.php');
                    exit();
                } else {
                    header('Location: ../index.php?error=suspended');
                    exit();
                }
            } else {
                header('Location: ../index.php?error=invalid');
                exit();
            }
        } else {
            header('Location: ../index.php?error=invalid');
            exit();
        }

        $stmt->close();
    }
    $conn->close();

}

?>
