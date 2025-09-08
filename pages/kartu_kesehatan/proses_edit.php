<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = trim($data['id'] ?? '');
$pasien_id = trim($data['pasien_id'] ?? '');
$no_kartu = trim($data['no_kartu'] ?? '');
$jenis_kartu = trim($data['jenis_kartu'] ?? '');
$berlaku_hingga = trim($data['berlaku_hingga'] ?? '');

if (!$id || !$pasien_id || !$no_kartu || !$jenis_kartu || !$berlaku_hingga) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

$stmt = $conn->prepare("UPDATE kartu_kesehatan SET pasien_id = ?, no_kartu = ?, jenis_kartu = ?, berlaku_hingga = ? WHERE id = ?");
$success = $stmt->execute([$pasien_id, $no_kartu, $jenis_kartu, $berlaku_hingga, $id]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Data kartu berhasil diupdate.' : 'Gagal mengupdate data kartu.'
]);
