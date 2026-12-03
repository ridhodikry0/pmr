<?php
// Kalau sudah login dan membuka halaman login, arahkan ke dashboard
if (isset($_SESSION['user']) && $menu == 'login' && !isset($_POST['login'])) {
    $menu = 'dashboard';
}
// Dashboard hanya boleh dibuka kalau sudah login
if ($menu == 'dashboard' && !isset($_SESSION['user'])) {
    $menu = 'login';
}