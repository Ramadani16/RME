<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'dokter'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

// Ambil data utama
$stmt = $conn->prepare("SELECT * FROM rekam_medis WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
    exit;
}

// Ambil daftar relasi
$pasien = $conn->query("SELECT id, nama FROM pasien ORDER BY nama ASC")->fetchAll(PDO::FETCH_ASSOC);
$dokter = $conn->query("SELECT id, nama FROM dokter ORDER BY nama ASC")->fetchAll(PDO::FETCH_ASSOC);
$obat = $conn->query("SELECT id, nama_obat FROM obat ORDER BY nama_obat ASC")->fetchAll(PDO::FETCH_ASSOC);
$ruang = $conn->query("SELECT id, nama_ruang FROM ruang ORDER BY nama_ruang ASC")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => $data,
    'pasien' => $pasien,
    'dokter' => $dokter,
    'obat' => $obat,
    'ruang' => $ruang
]);
