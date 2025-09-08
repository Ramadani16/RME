<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'dokter'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$pasien_id = $data['pasien_id'] ?? null;
$dokter_id = $data['dokter_id'] ?? null;
$tanggal_kunjungan = $data['tanggal_kunjungan'] ?? date('Y-m-d');
$keluhan = trim($data['keluhan'] ?? '');
$diagnosa = trim($data['diagnosa'] ?? '');
$tindakan = trim($data['tindakan'] ?? '');
$obat_id = $data['obat_id'] ?? null;
$ruang_id = $data['ruang_id'] ?? null;

if (!$id || !$pasien_id || !$dokter_id || !$keluhan || !$diagnosa || !$tindakan) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

$stmt = $conn->prepare("UPDATE rekam_medis SET pasien_id=?, dokter_id=?, tanggal_kunjungan=?, keluhan=?, diagnosa=?, tindakan=?, obat_id=?, ruang_id=? WHERE id=?");
$success = $stmt->execute([$pasien_id, $dokter_id, $tanggal_kunjungan, $keluhan, $diagnosa, $tindakan, $obat_id, $ruang_id, $id]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Data berhasil diperbarui.' : 'Gagal mengupdate data.'
]);
