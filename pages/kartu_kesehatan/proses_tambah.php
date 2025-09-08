<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);



$pasien_id = trim($data['pasien_id'] ?? '');
$no_kartu = trim($data['no_kartu'] ?? '');
$jenis_kartu = trim($data['jenis_kartu'] ?? '');
$berlaku_hingga = trim($data['berlaku_hingga'] ?? '');

if (!$pasien_id || !$no_kartu || !$jenis_kartu || !$berlaku_hingga) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

// Simpan ke tabel kartu_kesehatan
$stmt = $conn->prepare("INSERT INTO kartu_kesehatan (pasien_id, no_kartu, jenis_kartu, berlaku_hingga) VALUES (?, ?, ?, ?)");
$success = $stmt->execute([$pasien_id, $no_kartu, $jenis_kartu, $berlaku_hingga]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Kartu berhasil ditambahkan.' : 'Gagal menambahkan kartu.'
]);
