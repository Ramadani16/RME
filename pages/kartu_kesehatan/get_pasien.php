<?php
require '../../config/db.php';

header('Content-Type: application/json');

// Ambil data pasien dari database
$stmt = $conn->query("SELECT id, nama FROM pasien ORDER BY nama ASC");
$data = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data[] = $row;
}

echo json_encode($data);
