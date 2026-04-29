<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama_depan = htmlspecialchars($_POST['nama_depan'] ?? '', ENT_QUOTES, 'UTF-8');
    $nama_belakang = htmlspecialchars($_POST['nama_belakang'] ?? '', ENT_QUOTES, 'UTF-8');
    $user_name = htmlspecialchars($_POST['user_name'] ?? '', ENT_QUOTES, 'UTF-8');
    $password_baru = $_POST['password'] ?? '';

    // Ambil data foto lama
    $stmt_old = $conn->prepare("SELECT foto FROM penulis WHERE id = ?");
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $foto_lama = $stmt_old->get_result()->fetch_assoc()['foto'];
    $stmt_old->close();

    $foto_update = $foto_lama;

    // Jika ada upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['foto']['tmp_name'];
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) { echo json_encode(['status' => 'error', 'pesan' => 'Maksimal 2MB.']); exit; }
        
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if (!in_array($finfo->file($tmp_name), ['image/jpeg', 'image/png', 'image/jpg'])) {
            echo json_encode(['status' => 'error', 'pesan' => 'Tipe file tidak valid.']); exit;
        }

        $foto_update = uniqid() . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($tmp_name, 'uploads_penulis/' . $foto_update);

        // Hapus foto lama di server jika bukan default.png
        if ($foto_lama !== 'default.png' && file_exists('uploads_penulis/' . $foto_lama)) {
            unlink('uploads_penulis/' . $foto_lama);
        }
    }

    // Query Update dinamis (cek ganti password atau tidak)
    if (!empty($password_baru)) {
        $hashed = password_hash($password_baru, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
        $stmt->bind_param("sssssi", $nama_depan, $nama_belakang, $user_name, $hashed, $foto_update, $id);
    } else {
        $stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, foto=? WHERE id=?");
        $stmt->bind_param("ssssi", $nama_depan, $nama_belakang, $user_name, $foto_update, $id);
    }

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal update, Username mungkin sudah dipakai.']);
    }

    $stmt->close();
    $conn->close();
}
?>