<?php
require 'koneksi.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT id, nama_depan, nama_belakang, user_name, foto FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

header('Content-Type: application/json');
echo json_encode($result->fetch_assoc());

$stmt->close();
$conn->close();
?>