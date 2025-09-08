<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$nama_obat = trim($data['nama_obat'] ?? '');
$stok = trim($data['stok'] ?? '');
$keterangan = trim($data['keterangan'] ?? '');

if (!$nama_obat || !$stok || !$keterangan) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO obat (nama_obat, stok, keterangan) VALUES (?, ?, ?)");
$success = $stmt->execute([$nama_obat, $stok, $keterangan]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Obat ditambahkan.' : 'Gagal menambahkan obat.'
]);
