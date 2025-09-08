<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require '../../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

// Hapus user
$stmt = $conn->prepare("DELETE FROM kartu_kesehatan WHERE id = ?");
if ($stmt->execute([$id])) {
    echo json_encode(['success' => true, 'message' => 'Kartu pasien berhasil dihapus']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus kartu pasien']);
}
