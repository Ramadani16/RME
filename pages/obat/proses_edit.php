<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

// Cek jika bukan admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Ambil data dari JSON body
$data = json_decode(file_get_contents("php://input"), true);

// Ambil dan sanitasi data
$id          = intval($data['id'] ?? 0);
$nama_obat   = trim($data['nama_obat'] ?? '');
$stok        = trim($data['stok'] ?? '');
$keterangan  = trim($data['keterangan'] ?? '');

// Validasi sederhana
if ($id <= 0 || !$nama_obat || !$stok || !$keterangan) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

// Update ke database
$stmt = $conn->prepare("UPDATE obat SET nama_obat = ?, stok = ?, keterangan = ? WHERE id = ?");
$success = $stmt->execute([$nama_obat, $stok, $keterangan, $id]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Data berhasil diperbarui.' : 'Gagal memperbarui data.'
]);
