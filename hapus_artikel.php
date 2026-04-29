<?php
require 'koneksi.php';

$id = $_GET['id'] ?? 0;

// Ambil nama file gambar sebelum data dihapus
$stmt_gambar = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmt_gambar->bind_param("i", $id);
$stmt_gambar->execute();
$gambar = $stmt_gambar->get_result()->fetch_assoc()['gambar'];
$stmt_gambar->close();

// Hapus data dari database
$stmt = $conn->prepare("DELETE FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Hapus file fisik dari folder
    if (file_exists('uploads_artikel/' . $gambar)) {
        unlink('uploads_artikel/' . $gambar);
    }
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus data artikel']);
}

$stmt->close();
$conn->close();
?>