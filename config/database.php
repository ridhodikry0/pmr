<?php
session_start();

$host = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "db_pmr";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = mysqli_connect($host, $dbuser, $dbpass, $dbname);
    mysqli_set_charset($koneksi, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi gagal: " . htmlspecialchars($e->getMessage()));
}