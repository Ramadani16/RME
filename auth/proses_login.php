<?php
session_start();
include '../config/db.php'; // koneksi database pakai PDO

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'role' => $user['role']
    ];
    header("Location: ../index.php");
} else {
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: login.php");
}
exit;
