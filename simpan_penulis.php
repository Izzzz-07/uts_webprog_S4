<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_depan = htmlspecialchars($_POST['nama_depan'] ?? '', ENT_QUOTES, 'UTF-8');
    $nama_belakang = htmlspecialchars($_POST['nama_belakang'] ?? '', ENT_QUOTES, 'UTF-8');
    $user_name = htmlspecialchars($_POST['user_name'] ?? '', ENT_QUOTES, 'UTF-8');
    $password = $_POST['password'] ?? '';

    if (empty($nama_depan) || empty($nama_belakang) || empty($user_name) || empty($password)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Semua kolom teks wajib diisi!']);
        exit;
    }

    // Enkripsi Password sesuai ketentuan
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Set foto bawaan
    $foto_nama = 'default.png'; 

    // Proses Upload Foto jika user memilih file
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['foto']['tmp_name'];
        $ukuran = $_FILES['foto']['size'];

        // Validasi ukuran (Maks 2MB)
        if ($ukuran > 2 * 1024 * 1024) {
            echo json_encode(['status' => 'error', 'pesan' => 'Ukuran file maksimal 2 MB.']);
            exit;
        }

        // Validasi tipe file menggunakan finfo (sesuai ketentuan soal)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipe_file = $finfo->file($tmp_name);
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

        if (!in_array($tipe_file, $allowed_types)) {
            echo json_encode(['status' => 'error', 'pesan' => 'Tipe file tidak valid. Hanya JPG/PNG yang diizinkan.']);
            exit;
        }

        // Generate nama file unik agar tidak bentrok
        $ekstensi = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nama = uniqid() . '.' . $ekstensi;
        $tujuan = 'uploads_penulis/' . $foto_nama;

        if (!move_uploaded_file($tmp_name, $tujuan)) {
            echo json_encode(['status' => 'error', 'pesan' => 'Gagal mengunggah foto.']);
            exit;
        }
    }

    // Simpan ke database menggunakan prepared statements
    $stmt = $conn->prepare("INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama_depan, $nama_belakang, $user_name, $hashed_password, $foto_nama);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sukses', 'pesan' => 'Penulis berhasil ditambahkan']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan data (Username mungkin sudah ada)']);
    }

    $stmt->close();
    $conn->close();
}
?>