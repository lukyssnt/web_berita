<?php
// Konfigurasi Database (Support Docker & Localhost)
$host = getenv('DB_HOST') ?: "localhost";
$user = getenv('DB_USER') ?: "root";
$pass = getenv('DB_PASS') ?: ""; // Password kosong untuk XAMPP default
$db_name = getenv('DB_NAME') ?: "db_ipnu_ippnu";

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>