<?php
session_start();
header('Content-Type: application/json');

// Cek hak akses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
    exit;
}

require '../../config/db.php';

// Ambil dan decode JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validasi data
if (!$data || !isset($data['id'], $data['nik'], $data['nama'], $data['jenis_kelamin'], $data['tanggal_lahir'], $data['no_hp'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$id = $data['id'];
$nik = trim($data['nik']);
$nama = trim($data['nama']);
$jenis_kelamin = trim($data['jenis_kelamin']);
$tanggal_lahir = trim($data['tanggal_lahir']);
$no_hp = trim($data['no_hp']);

if (empty($nik) || empty($nama) || empty($jenis_kelamin) || empty($tanggal_lahir) || empty($no_hp)) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE pasien SET nik = ?, nama = ?, jenis_kelamin = ?, tanggal_lahir = ?, no_hp = ? WHERE id = ?");
    $stmt->execute([$nik, $nama, $jenis_kelamin, $tanggal_lahir, $no_hp, $id]);

    echo json_encode(['success' => true, 'message' => 'Data pasien berhasil diupdate']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Gagal update: ' . $e->getMessage()]);
}
