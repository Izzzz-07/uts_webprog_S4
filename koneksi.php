<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_blog";

// Membuat koneksi dengan mysqli
$conn = new mysqli($host, $user, $pass, $db);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>