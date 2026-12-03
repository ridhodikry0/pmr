<?php
// Helper: ambil satu baris user dengan prepared statement
function getUser($koneksi, $kolom, $nilai) {
    $kolom = ($kolom === 'email') ? 'email' : 'username'; // whitelist
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE $kolom = ?");
    mysqli_stmt_bind_param($stmt, "s", $nilai);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}