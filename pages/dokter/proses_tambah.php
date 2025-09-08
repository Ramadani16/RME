<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$nama = trim($data['nama'] ?? '');
$spesialis = trim($data['spesialis'] ?? '');
$no_hp = trim($data['no_hp'] ?? '');

if (!$nama || !$spesialis || !$no_hp) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO dokter (nama, spesialis, no_hp) VALUES (?, ?, ?)");
$success = $stmt->execute([$nama, $spesialis, $no_hp]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Dokter ditambahkan.' : 'Gagal menambahkan dokter.'
]);
