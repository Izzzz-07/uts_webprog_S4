<?php
require 'koneksi.php';

// Query untuk mengambil semua data kategori
$query = "SELECT * FROM kategori_artikel ORDER BY id DESC";
$result = $conn->query($query);

$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Kembalikan data dalam format JSON
header('Content-Type: application/json');
echo json_encode($data);

$conn->close();
?>