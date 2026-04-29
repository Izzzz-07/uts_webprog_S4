<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitasi input
    $nama_kategori = htmlspecialchars($_POST['nama_kategori'] ?? '', ENT_QUOTES, 'UTF-8');
    $keterangan = htmlspecialchars($_POST['keterangan'] ?? '', ENT_QUOTES, 'UTF-8');

    if (empty($nama_kategori)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Nama kategori wajib diisi']);
        exit;
    }

    // Menggunakan prepared statement mysqli
    $stmt = $conn->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama_kategori, $keterangan);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sukses', 'pesan' => 'Kategori berhasil ditambahkan']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan data: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>