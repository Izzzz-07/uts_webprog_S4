<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $judul = htmlspecialchars($_POST['judul'] ?? '', ENT_QUOTES, 'UTF-8');
    $id_penulis = (int)($_POST['id_penulis'] ?? 0);
    $id_kategori = (int)($_POST['id_kategori'] ?? 0);
    $isi = htmlspecialchars($_POST['isi'] ?? '', ENT_QUOTES, 'UTF-8');

    // Ambil data gambar lama
    $stmt_old = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $gambar_lama = $stmt_old->get_result()->fetch_assoc()['gambar'];
    $stmt_old->close();

    $gambar_update = $gambar_lama;

    // Jika ada upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['gambar']['tmp_name'];
        if ($_FILES['gambar']['size'] > 2 * 1024 * 1024) { echo json_encode(['status' => 'error', 'pesan' => 'Maksimal 2MB.']); exit; }
        
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if (!in_array($finfo->file($tmp_name), ['image/jpeg', 'image/png', 'image/jpg'])) {
            echo json_encode(['status' => 'error', 'pesan' => 'Tipe file tidak valid.']); exit;
        }

        $gambar_update = uniqid() . '.' . pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($tmp_name, 'uploads_artikel/' . $gambar_update);

        // Hapus gambar lama dari server
        if (file_exists('uploads_artikel/' . $gambar_lama)) {
            unlink('uploads_artikel/' . $gambar_lama);
        }
    }

    $stmt = $conn->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
    $stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $gambar_update, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal update data artikel.']);
    }

    $stmt->close();
    $conn->close();
}
?>