<?php

// ===================== REGISTER =====================
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jabatan  = $_POST['jabatan'];

    if ($jabatan == 'Ketua Unit') {
        $msg = "Login berhasil sebagai Ketua Unit. Silakan tinjau laporan kegiatan dan jadwal siaga relawan.";
    } elseif ($jabatan == 'Sekretaris') {
        $msg = "Login berhasil sebagai Sekretaris. Data absensi anggota dan arsip surat tugas siap dikelola.";
    } elseif ($jabatan == 'Bendahara') {
        $msg = "Login berhasil sebagai Bendahara. Laporan kas dana kemanusiaan dan anggaran P3K ditampilkan.";
    } else {
        $msg = "Daftar stok perlengkapan P3K dan kotak medis ditampilkan.";
    }

    try {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO users (username, email, password, jabatan, message) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $username, $email, $password, $jabatan, $msg);
        mysqli_stmt_execute($stmt);
        $notif = "<p style='color:green;'>Registrasi berhasil! Silakan login.</p>";
        $menu = 'login';
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $notif = "<p style='color:red;'>Registrasi gagal! Username sudah terdaftar.</p>";
        } else {
            $notif = "<p style='color:red;'>Registrasi gagal! " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        $menu = 'register';
    }
}

// ===================== LOGIN =====================
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $row = getUser($koneksi, 'username', $username);

    if ($row) {
        if ($row['failed_login'] >= 3) {
            // Salah 3x -> wajib OTP
            $otp = rand(1000, 9999);
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET otp=? WHERE username=?");
            mysqli_stmt_bind_param($stmt, "ss", $otp, $username);
            mysqli_stmt_execute($stmt);

            $_SESSION['otp_user'] = $username;
            $notif = "<p style='color:orange;'>Password salah 3x! Kode OTP simulasi dikirim ke email <b>"
                   . htmlspecialchars($row['email']) . "</b>. Kode OTP Anda: <b>$otp</b></p>";
            $menu = 'verifikasi_otp';

        } elseif (password_verify($password, $row['password'])) {
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET failed_login=0 WHERE username=?");
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);

            $_SESSION['user'] = $row;
            $menu = 'dashboard';

        } else {
            $new_failed = $row['failed_login'] + 1;
            $stmt = mysqli_prepare($koneksi, "UPDATE users SET failed_login=? WHERE username=?");
            mysqli_stmt_bind_param($stmt, "is", $new_failed, $username);
            mysqli_stmt_execute($stmt);

            $notif = "<p style='color:red;'>Password salah! Percobaan ke-$new_failed dari 3.</p>";
        }
    } else {
        $notif = "<p style='color:red;'>Akun untuk jabatan ini belum terdaftar. Silakan register dulu.</p>";
    }
}

// ===================== VERIFIKASI OTP LOGIN =====================
if (isset($_POST['verify_otp'])) {
    $input_otp = trim($_POST['otp']);
    $username  = isset($_SESSION['otp_user']) ? $_SESSION['otp_user'] : '';

    $row = $username ? getUser($koneksi, 'username', $username) : null;

    if ($row && $row['otp'] !== null && $row['otp'] === $input_otp) {
        $stmt = mysqli_prepare($koneksi, "UPDATE users SET failed_login=0, otp=NULL WHERE username=?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        unset($_SESSION['otp_user']);
        $_SESSION['user'] = $row;
        $menu = 'dashboard';
    } else {
        $notif = "<p style='color:red;'>Kode OTP salah!</p>";
        $menu = 'verifikasi_otp';
    }
}

// ===================== LUPA PASSWORD =====================
if (isset($_POST['request_forgot'])) {
    $email = trim($_POST['email']);
    $row = getUser($koneksi, 'email', $email);

    if ($row) {
        $otp = rand(1000, 9999);
        $stmt = mysqli_prepare($koneksi, "UPDATE users SET otp=? WHERE email=?");
        mysqli_stmt_bind_param($stmt, "ss", $otp, $email);
        mysqli_stmt_execute($stmt);

        $_SESSION['forgot_email'] = $email;
        $notif = "<p style='color:green;'>OTP Ganti Password dikirim ke email "
               . htmlspecialchars($email) . ". Kode OTP Anda: <b>$otp</b></p>";
        $menu = 'reset_password';
    } else {
        $notif = "<p style='color:red;'>Email tidak terdaftar!</p>";
        $menu = 'forgot_password';
    }
}

if (isset($_POST['update_password'])) {
    $input_otp = trim($_POST['otp']);
    $new_pass  = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $email     = isset($_SESSION['forgot_email']) ? $_SESSION['forgot_email'] : '';

    $row = $email ? getUser($koneksi, 'email', $email) : null;

    if ($row && $row['otp'] !== null && $row['otp'] === $input_otp) {
        // Reset password sekaligus reset counter gagal login
        $stmt = mysqli_prepare($koneksi,
            "UPDATE users SET password=?, otp=NULL, failed_login=0 WHERE email=?");
        mysqli_stmt_bind_param($stmt, "ss", $new_pass, $email);
        mysqli_stmt_execute($stmt);

        unset($_SESSION['forgot_email']);
        $notif = "<p style='color:green;'>Password berhasil diubah! Silakan login.</p>";
        $menu = 'login';
    } else {
        $notif = "<p style='color:red;'>Kode OTP salah!</p>";
        $menu = 'reset_password';
    }
}

// ===================== LOGOUT =====================
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}