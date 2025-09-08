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

$stmt = $conn->prepare("DELETE FROM rekam_medis WHERE id = ?");
$success = $stmt->execute([$id]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
]);
