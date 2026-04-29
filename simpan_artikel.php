<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitasi input
    $judul = htmlspecialchars($_POST['judul'] ?? '', ENT_QUOTES, 'UTF-8');
    $id_penulis = (int)($_POST['id_penulis'] ?? 0);
    $id_kategori = (int)($_POST['id_kategori'] ?? 0);
    $isi = htmlspecialchars($_POST['isi'] ?? '', ENT_QUOTES, 'UTF-8');

    // Validasi kosong
    if (empty($judul) || empty($id_penulis) || empty($id_kategori) || empty($isi)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Semua data teks wajib diisi.']);
        exit;
    }

    // WAJIB UPLOAD GAMBAR
    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => 'error', 'pesan' => 'Upload gambar artikel wajib dilakukan.']);
        exit;
    }

    $tmp_name = $_FILES['gambar']['tmp_name'];
    $ukuran = $_FILES['gambar']['size'];

    // Validasi ukuran maksimal 2MB
    if ($ukuran > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'pesan' => 'Ukuran gambar maksimal 2 MB.']);
        exit;
    }

    // Validasi tipe file dengan finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipe_file = $finfo->file($tmp_name);
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

    if (!in_array($tipe_file, $allowed_types)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Tipe file tidak valid.']);
        exit;
    }

    // Generate nama unik dan pindahkan file
    $ekstensi = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $nama_gambar = uniqid() . '.' . $ekstensi;
    $tujuan = 'uploads_artikel/' . $nama_gambar;

    if (!move_uploaded_file($tmp_name, $tujuan)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan file gambar.']);
        exit;
    }

    // BUAT TANGGAL OTOMATIS (Sesuai Soal)
    date_default_timezone_set('Asia/Jakarta');
    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan = [
        1=>'Januari', 2=>'Februari', 3=>'Maret',
        4=>'April',   5=>'Mei',      6=>'Juni',
        7=>'Juli',    8=>'Agustus',  9=>'September',
        10=>'Oktober',11=>'November',12=>'Desember'
    ];
    $sekarang    = new DateTime();
    $nama_hari   = $hari[$sekarang->format('w')];
    $tanggal     = $sekarang->format('j');
    $nama_bulan  = $bulan[(int)$sekarang->format('n')];
    $tahun       = $sekarang->format('Y');
    $jam         = $sekarang->format('H:i');
    
    // Hasil format: Senin, 13 April 2026 | 15:17
    $hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";

    // Simpan ke Database
    $stmt = $conn->prepare("INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $hari_tanggal);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan artikel ke database.']);
    }

    $stmt->close();
    $conn->close();
}
?>