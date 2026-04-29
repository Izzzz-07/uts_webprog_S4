<?php
require 'koneksi.php';

$id = $_GET['id'] ?? 0;

// Cek apakah kategori masih dipakai di tabel artikel 
$cek_artikel = $conn->prepare("SELECT id FROM artikel WHERE id_kategori = ?");
$cek_artikel->bind_param("i", $id);
$cek_artikel->execute();
$hasil_cek = $cek_artikel->get_result();

if ($hasil_cek->num_rows > 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Kategori tidak dapat dihapus karena masih memiliki artikel.']);
    exit;
}
$cek_artikel->close();

// Jika aman, lakukan penghapusan
$stmt = $conn->prepare("DELETE FROM kategori_artikel WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus data']);
}

$stmt->close();
$conn->close();
?>