<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: auth/login.php');
    exit;
}

$role = $_SESSION['user']['role'];

if ($role === 'admin') {
    header('Location: dashboard/admin.php');
} elseif ($role === 'dokter') {
    header('Location: dashboard/dokter.php');
} else {
    echo "Role tidak dikenali.";
}


exit;
