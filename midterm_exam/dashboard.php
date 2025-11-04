<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';

if ($_SESSION['role'] === 'superadmin') {
    include 'superadmin_dashboard.php';
} elseif ($_SESSION['role'] === 'admin') {
    include 'admin_dashboard.php';
} elseif ($_SESSION['role'] === 'user') {
    include 'user_dashboard.php';
}

include 'includes/footer.php';

?>
