<?php
require 'koneksi.php';

$id = $_GET['id'] ?? 0;

// Cek relasi ke artikel
$cek_artikel = $conn->prepare("SELECT id FROM artikel WHERE id_penulis = ?");
$cek_artikel->bind_param("i", $id);
$cek_artikel->execute();
if ($cek_artikel->get_result()->num_rows > 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Penulis tidak bisa dihapus karena memiliki artikel.']);
    exit;
}
$cek_artikel->close();

// Ambil nama foto sebelum dihapus
$stmt_foto = $conn->prepare("SELECT foto FROM penulis WHERE id = ?");
$stmt_foto->bind_param("i", $id);
$stmt_foto->execute();
$foto = $stmt_foto->get_result()->fetch_assoc()['foto'];
$stmt_foto->close();

// Hapus dari database
$stmt = $conn->prepare("DELETE FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Hapus file fisik jika bukan default.png
    if ($foto !== 'default.png' && file_exists('uploads_penulis/' . $foto)) {
        unlink('uploads_penulis/' . $foto);
    }
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus data']);
}

$stmt->close();
$conn->close();
?>