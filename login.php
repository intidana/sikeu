<?php
session_start();
require 'config/database.php';
// If user is already logged in, redirect to the dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo htmlspecialchars($PENGATURAN['nama_aplikasi'] ?? 'SIKeu-RT'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <h2>Login <?php echo htmlspecialchars($PENGATURAN['nama_aplikasi'] ?? 'SIKeu-RT'); ?></h2>
        <p>Sistem Informasi Keuangan RT</p>
        <?php
        // Display an error message if login fails
        if(isset($_GET['error'])){
            echo '<p class="error-message">Username atau password salah!</p>';
        }
        ?>
        <form action="actions/aksi_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-full-width">Login</button>
        </form>
    </div>
</body>
</html>