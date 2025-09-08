<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require '../../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username']);
$nama_lengkap = trim($data['nama_lengkap']);
$password = $data['password'];
$role = $data['role'];

if (!$username || !$nama_lengkap || !$password || !$role) {
    echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => false, 'message' => 'Username sudah digunakan']);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, nama_lengkap, password, role) VALUES (?, ?, ?, ?)");
$success = $stmt->execute([$username, $nama_lengkap, $hashed, $role]);

echo json_encode(['success' => $success]);
