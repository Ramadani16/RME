<?php
$host = "localhost";
$dbname = "rekam_medis";
$user = "root";
$pass = "";
define('BASE_URL', '/rekam-medis/');
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
