<?php
header('Content-Type: application/json');
session_start();
require '../../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM ruang WHERE id = ?");
$success = $stmt->execute([$id]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Ruang berhasil dihapus.' : 'Gagal menghapus ruang.'
]);
