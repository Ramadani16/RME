<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require '../../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$username = trim($data['username']);
$nama_lengkap = trim($data['nama_lengkap']);
$role = $data['role'];

if (!$id || !$username || !$nama_lengkap || !$role) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

// Cek username unik kecuali dirinya sendiri
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
$stmt->execute([$username, $id]);
if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => false, 'message' => 'Username sudah digunakan user lain.']);
    exit;
}

// Update data
$stmt = $conn->prepare("UPDATE users SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?");
$success = $stmt->execute([$username, $nama_lengkap, $role, $id]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Update berhasil' : 'Update gagal'
]);
?>
