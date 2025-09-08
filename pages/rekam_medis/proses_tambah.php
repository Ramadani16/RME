<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

// Cek autentikasi dan peran
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'dokter'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Ambil dan validasi data dari JSON
$data = json_decode(file_get_contents("php://input"), true);

$pasien_id  = intval($data['pasien_id'] ?? 0);
$dokter_id  = intval($data['dokter_id'] ?? 0);
$keluhan    = trim($data['keluhan'] ?? '');
$diagnosa   = trim($data['diagnosa'] ?? '');
$tindakan   = trim($data['tindakan'] ?? '');
$obat_id    = !empty($data['obat_id']) ? intval($data['obat_id']) : null;
$ruang_id   = !empty($data['ruang_id']) ? intval($data['ruang_id']) : null;
$tanggal    = date('Y-m-d');

// Validasi minimal
if (!$pasien_id || !$dokter_id || !$keluhan || !$diagnosa || !$tindakan) {
    echo json_encode(['success' => false, 'message' => 'Field wajib tidak boleh kosong.']);
    exit;
}

// Query insert
$query = "INSERT INTO rekam_medis (tanggal_kunjungan, pasien_id, dokter_id, keluhan, diagnosa, tindakan, obat_id, ruang_id) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);

$success = $stmt->execute([
    $tanggal,
    $pasien_id,
    $dokter_id,
    $keluhan,
    $diagnosa,
    $tindakan,
    $obat_id,
    $ruang_id
]);

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Rekam medis berhasil ditambahkan.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menambahkan data.']);
}
