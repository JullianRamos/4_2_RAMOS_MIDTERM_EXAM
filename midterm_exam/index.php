<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FARAPHERIALS COMPUTER SHOP</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="login-container">
        <h2>FARAPHERIALS COMPUTER SHOP</h2>
        <p>PC PERIPHERALS AND SYSTEM UNIT COMPONENTS</p>
                <?php
        if (isset($_GET['error'])) {
            echo '<p style="color: red;">';
            if ($_GET['error'] === 'invalid') {
                echo 'Invalid username or password.';
            } elseif ($_GET['error'] === 'suspended') {
                echo 'Your account has been suspended.';
            }
            echo '</p>';
        }
        ?>
        <form action="actions/login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
