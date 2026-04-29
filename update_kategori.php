<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama_kategori = htmlspecialchars($_POST['nama_kategori'] ?? '', ENT_QUOTES, 'UTF-8');
    $keterangan = htmlspecialchars($_POST['keterangan'] ?? '', ENT_QUOTES, 'UTF-8');

    $stmt = $conn->prepare("UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama_kategori, $keterangan, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal update data']);
    }

    $stmt->close();
    $conn->close();
}
?>