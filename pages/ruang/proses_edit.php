<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? '';
$nama_ruang = trim($data['nama_ruang'] ?? '');
$kapasitas = trim($data['kapasitas'] ?? '');
$keterangan = trim($data['keterangan'] ?? '');

if (!$id || !$nama_ruang || !$kapasitas || !$keterangan) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

$stmt = $conn->prepare("UPDATE ruang SET nama_ruang=?, kapasitas=?, keterangan=? WHERE id=?");
$success = $stmt->execute([$nama_ruang, $kapasitas, $keterangan, $id]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Data berhasil diperbarui.' : 'Gagal mengupdate data.'
]);
