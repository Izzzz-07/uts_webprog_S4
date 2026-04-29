<?php
require 'koneksi.php';

// Menggunakan JOIN untuk mengambil nama kategori dan nama penulis
$query = "
    SELECT 
        artikel.id, 
        artikel.judul, 
        artikel.gambar, 
        artikel.hari_tanggal, 
        kategori_artikel.nama_kategori, 
        penulis.nama_depan, 
        penulis.nama_belakang
    FROM artikel
    JOIN kategori_artikel ON artikel.id_kategori = kategori_artikel.id
    JOIN penulis ON artikel.id_penulis = penulis.id
    ORDER BY artikel.id DESC
";

$result = $conn->query($query);

$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($data);

$conn->close();
?>