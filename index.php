<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$notif = "";
$menu  = isset($_GET['menu']) ? $_GET['menu'] : 'login';

require_once __DIR__ . '/includes/auth_process.php';
require_once __DIR__ . '/includes/auth_check.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi PMR</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="card">
    <?php echo $notif; ?>

    <?php if ($menu == 'login'): ?>
        <?php require __DIR__ . '/views/login.php'; ?>

    <?php elseif ($menu == 'register'): ?>
        <?php require __DIR__ . '/views/register.php'; ?>

    <?php elseif ($menu == 'verifikasi_otp'): ?>
        <?php require __DIR__ . '/views/verifikasi_otp.php'; ?>

    <?php elseif ($menu == 'forgot_password'): ?>
        <?php require __DIR__ . '/views/forgot_password.php'; ?>

    <?php elseif ($menu == 'reset_password'): ?>
        <?php require __DIR__ . '/views/reset_password.php'; ?>

    <?php elseif ($menu == 'dashboard'): ?>
        <?php require __DIR__ . '/views/dashboard.php'; ?>
    <?php endif; ?>
</div>
</body>
</html>