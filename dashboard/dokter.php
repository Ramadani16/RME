<?php
ob_start();
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dokter') {
    header("Location: ../auth/login.php");
    exit;
}

$current = 'dokter.php';
include '../config/db.php';
include '../includes/header.php';

// ==== QUERY DATABASE ====
$pasien = $conn->query("SELECT COUNT(*) AS total FROM pasien")->fetch(PDO::FETCH_ASSOC);
$dokter = $conn->query("SELECT COUNT(*) AS total FROM dokter")->fetch(PDO::FETCH_ASSOC);
$rekamMedis = $conn->query("SELECT COUNT(*) AS total FROM rekam_medis")->fetch(PDO::FETCH_ASSOC);
$obat = $conn->query("SELECT COUNT(*) AS total FROM obat")->fetch(PDO::FETCH_ASSOC);
$ruang = $conn->query("SELECT COUNT(*) AS total FROM ruang")->fetch(PDO::FETCH_ASSOC);
$user = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch(PDO::FETCH_ASSOC);

ob_end_flush();
?>

<style>
    .icon-wrapper {
        width: 50px;
        height: 40px;
        background-color: rgba(13, 110, 253, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
    }

    .card-stat:hover .icon-wrapper {
        background-color: rgba(13, 110, 253, 0.15);
    }

    .card-stat {
        border: none;
        border-radius: 0.75rem;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.07);
        transition: all 0.3s ease;
        height: 100%;
    }

    .card-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .card-stat .card-body {
        padding: 1rem !important;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .card-stat .card-title {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .card-stat .fs-2 {
        font-size: 2rem !important;
        margin: 0.25rem 0;
    }

    .card-header-modern {
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        padding: 20px;
        margin-bottom: 25px;
    }

    .card-header-modern h2 {
        font-weight: 600;
        color: rgb(0, 0, 0);
    }

    .card-header-modern p {
        margin-bottom: 0;
        color: #6c757d;
    }

    .chart-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        padding: 20px;
        background-color: #fff;
        height: 100%;
    }

    .chart-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .chart-card canvas {
        width: 100% !important;
        height: 130px !important;
    }

    @media (max-width: 767.98px) {
        .content {
            margin-left: 0;
        }

        .card-header-modern {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 10px;
        }

        .chart-card canvas {
            height: 200px !important;
        }
    }
</style>

<div class="wrapper d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="content">
        <div class="container-fluid">

            <!-- Header -->
            <div class="card-header-modern d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2 class="mb-1"><i class="bi bi-speedometer2 me-2"></i>Dashboard Dokter</h2>
                    <p>Selamat datang, <?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?></p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary rectangle-pill d-flex align-items-center gap-2" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-5"></i>
                        <?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>

            <!-- Statistik -->
            <div class="row">
                <!-- Total Pasien -->
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-stat text-center">
                        <div class="card-body">
                            <div class="icon-wrapper mb-3">
                                <i class="bi bi-person-lines-fill fs-3 text-success"></i>
                            </div>
                            <h6 class="card-title">Total Pasien</h6>
                            <p class="fs-2 fw-bold text-success"><?= $pasien['total'] ?></p>
                        </div>
                    </div>
                </div>

                <!-- Rekam Medis -->
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-stat text-center">
                        <div class="card-body">
                            <div class="icon-wrapper mb-3">
                                <i class="bi bi-journal-text fs-3 text-warning"></i>
                            </div>
                            <h6 class="card-title">Rekam Medis</h6>
                            <p class="fs-2 fw-bold text-warning"><?= $rekamMedis['total'] ?></p>
                        </div>
                    </div>
                </div>

                <!-- Obat -->
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-stat text-center">
                        <div class="card-body">
                            <div class="icon-wrapper mb-3">
                                <i class="bi bi-capsule-pill fs-3 text-danger"></i>
                            </div>
                            <h6 class="card-title">Total Obat</h6>
                            <p class="fs-2 fw-bold text-danger"><?= $obat['total'] ?></p>
                        </div>
                    </div>
                </div>

                <!-- Ruang -->
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-stat text-center">
                        <div class="card-body">
                            <div class="icon-wrapper mb-3">
                                <i class="bi bi-door-open-fill fs-3 text-primary"></i>
                            </div>
                            <h6 class="card-title">Total Ruang</h6>
                            <p class="fs-2 fw-bold text-primary"><?= $ruang['total'] ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik + Info -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="chart-card">
                        <h5 class="mb-3"><i class="bi bi-bar-chart-fill me-2"></i>Statistik Data</h5>
                        <canvas id="dashboardChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="chart-card">
                        <h5 class="mb-3"><i class="bi bi-info-circle-fill me-2"></i>Informasi Sistem</h5>
                        <p>Sistem ini digunakan untuk mencatat data dokter, pasien, rekam medis, obat, dan ruang secara terpusat dan efisien.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="container mt-4 mb-4">
            <div class="card-body text-end py-3 pe-4">
                <small class="text-muted">&copy; <?= date('Y') ?> Didi Purwadi - Sistem Rekam Medis | All rights reserved.</small>
            </div>
        </div>
    </div>
</div>

<!-- Chart JS -->
<script>
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    const dashboardChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Dokter', 'Pasien', 'Rekam Medis', 'User'],
            datasets: [{
                label: 'Jumlah',
                data: [
                    <?= $dokter['total'] ?>,
                    <?= $pasien['total'] ?>,
                    <?= $rekamMedis['total'] ?>,
                    <?= $user['total'] ?>
                ],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.7)',
                    'rgba(12, 200, 112, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(220, 12, 33, 0.7)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(25, 135, 84, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

<?php include '../includes/footer.php'; ?>