<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$nama_ruang = trim($data['nama_ruang'] ?? '');
$kapasitas = trim($data['kapasitas'] ?? '');
$keterangan = trim($data['keterangan'] ?? '');

if (!$nama_ruang || !$kapasitas || !$keterangan) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO ruang (nama_ruang, kapasitas, keterangan) VALUES (?, ?, ?)");
$success = $stmt->execute([$nama_ruang, $kapasitas, $keterangan]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Ruang berhasil ditambahkan.' : 'Gagal menambahkan ruang.'
]);
