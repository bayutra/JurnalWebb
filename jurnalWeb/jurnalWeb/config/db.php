<?php
$servername = "localhost";
$username = "root"; // Sesuaikan dengan username phpMyAdmin Anda
$password = ""; // Sesuaikan dengan password phpMyAdmin Anda
$dbname = "trading_journal"; // Nama database yang Anda buat

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
