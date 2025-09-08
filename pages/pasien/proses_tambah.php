<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$nik = trim($data['nik'] ?? '');
$nama = trim($data['nama'] ?? '');
$jenis_kelamin = trim($data['jenis_kelamin'] ?? '');
$tanggal_lahir = trim($data['tanggal_lahir'] ?? '');
$no_hp = trim($data['no_hp'] ?? '');


if (!$nik || !$nama || !$jenis_kelamin || !$tanggal_lahir || !$no_hp) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO pasien (nik, nama, jenis_kelamin, tanggal_lahir, no_hp) VALUES (?, ?, ?,?, ?)");
$success = $stmt->execute([$nik, $nama, $jenis_kelamin, $tanggal_lahir, $no_hp]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Pasien ditambahkan.' : 'Gagal menambahkan pasien.'
]);
