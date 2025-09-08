<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
    exit;
}

require '../../config/db.php';

// Ambil dan decode JSON input
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id'], $data['nama'], $data['spesialis'], $data['no_hp'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$id = $data['id'];
$nama = trim($data['nama']);
$spesialis = trim($data['spesialis']);
$no_hp = trim($data['no_hp']);

if (empty($nama) || empty($spesialis) || empty($no_hp)) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE dokter SET nama = ?, spesialis = ?, no_hp = ? WHERE id = ?");
    $stmt->execute([$nama, $spesialis, $no_hp, $id]);

    echo json_encode(['success' => true, 'message' => 'Data dokter berhasil diupdate']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Gagal update: ' . $e->getMessage()]);
}
