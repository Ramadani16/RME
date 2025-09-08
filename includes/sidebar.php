<?php
$role = $_SESSION['user']['role'];
$current = basename($_SERVER['PHP_SELF']);
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

<style>
    /* ====== Sidebar ====== */

    .sidebar {
        width: 250px;
        min-height: 100vh;
        background-color: rgb(11, 93, 216);
        box-shadow: 5px 0 15px rgba(50, 50, 50, 0.3);
        border-top-right-radius: 7px;
        border-bottom-right-radius: 7px;
        transition: width 0.3s ease;
        overflow-x: hidden;
        position: relative;
    }

    .sidebar.collapsed {
        width: 70px !important;
    }

    /* ====== Logo dan Judul (Dual Version) ====== */
    .sidebar-expanded,
    .sidebar-collapsed {
        text-align: center;
        margin-top: 25px;
        transition: all 0.3s ease;
    }

    .logo-big {
        width: 90px;
        transition: all 0.3s ease;
    }

    .logo-small {
        width: 40px;
        height: auto;
    }

    .sidebar-expanded h4 {
        color: white;
        margin-top: 10px;
        font-size: 1.1rem;
    }

    .sidebar-expanded hr {
        width: 80%;
        margin: 10px auto;
        border-top: 1px solid white;
        opacity: 1;
    }

    /* Hide one of the versions depending on state */
    .sidebar-collapsed {
        display: none;
    }

    .sidebar.collapsed .sidebar-expanded {
        display: none;
    }

    .sidebar.collapsed .sidebar-collapsed {
        display: block;
    }

    /* ====== Tombol Collapse ====== */
    .btn-toggle-sidebar {
        position: absolute;
        top: 9px;
        right: 8px;
        width: 25px;
        height: 25px;
        background-color: rgb(25, 74, 221);
        /* warna biru solid */
        color: rgb(255, 255, 255);
        /* ikon putih */
        border-radius: 70%;
        box-shadow: 0 2px 6px rgba(0, 0, 15, 0.15);
        /* shadow lembut */
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 1000;
    }


    .btn-toggle-sidebar:hover {
        background-color: #e9f2ff;
        transform: scale(1.05);
        cursor: pointer;
    }

    .btn-toggle-sidebar i {
        font-size: 16px;
        transition: transform 0.3s ease;
    }

    .sidebar.collapsed .btn-toggle-sidebar {
        right: 3px;
    }

    .sidebar.collapsed .btn-toggle-sidebar i {
        transform: rotate(180deg);
    }

    /* ====== Menu Link ====== */
    .sidebar .nav-link {
        color: #fff;
        padding: 9px 15px;
        margin-bottom: 5px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 500;
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .sidebar .nav-link i {
        pointer-events: none;
    }

    .sidebar .nav-link .menu-text {
        margin-left: 10px;
        white-space: nowrap;
        transition: opacity 0.3s ease, margin-left 0.3s ease;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 10px;
    }

    .sidebar.collapsed .nav-link .menu-text {
        opacity: 0;
        margin-left: 0;
        width: 0;
        overflow: hidden;
    }

    /* ====== Active Menu Link ====== */
    .sidebar .nav-link.active {
        background-color: #ffffff;
        color: #0d6efd !important;
        font-weight: bold;
    }
</style>


<div class="sidebar d-flex flex-column p-3 text-white position-relative" id="sidebar">
    <button id="toggleSidebar" class="btn btn-toggle-sidebar">
        <i class="bi bi-arrow-bar-left" id="toggleIcon"></i>
    </button>


    <div class="sidebar-header sidebar-expanded text-center mt-4">
        <img src="<?= BASE_URL ?>assets/logo.png" alt="Logo" class="logo-big mb-2">
        <h5 class="text-white mb-0">Rekam Medis</h5>
        <hr class="bg-white mt-2" style="height: 1px; opacity: 1;">
    </div>


    <div class="sidebar-header sidebar-collapsed text-center mt-4">
        <img src="<?= BASE_URL ?>assets/logo.png" alt="Logo" class="logo-small">
    </div>


    <div class="mt-3">
        <?php if ($role === 'admin'): ?>
            <a href="<?= BASE_URL ?>dashboard/admin.php" class="nav-link <?= $current == 'admin.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i><span class="menu-text">Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>pages/user/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'pages/user') !== false ? 'active' : '' ?>">
                <i class="bi bi-people"></i><span class="menu-text">Data User</span>
            </a>
            <a href="<?= BASE_URL ?>pages/dokter/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'dokter') ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i><span class="menu-text">Data Dokter</span>
            </a>
            <a href="<?= BASE_URL ?>pages/pasien/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'pasien') ? 'active' : '' ?>">
                <i class="bi bi-person-lines-fill"></i><span class="menu-text">Data Pasien</span>
            </a>
            <a href="<?= BASE_URL ?>pages/kartu_kesehatan/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'kartu_kesehatan') ? 'active' : '' ?>">
                <i class="bi bi-card-heading"></i><span class="menu-text">Kartu Kesehatan</span>
            </a>
            <a href="<?= BASE_URL ?>pages/obat/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'obat') ? 'active' : '' ?>">
                <i class="bi bi-capsule-pill"></i><span class="menu-text">Obat</span>
            </a>
            <a href="<?= BASE_URL ?>pages/ruang/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'ruang') ? 'active' : '' ?>">
                <i class="bi bi-door-open"></i><span class="menu-text">Ruang</span>
            </a>
            <a href="<?= BASE_URL ?>pages/rekam_medis/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'rekam_medis') ? 'active' : '' ?>">
                <i class="bi bi-journal-text"></i><span class="menu-text">Rekam Medis</span>
            </a>
        <?php elseif ($role === 'dokter'): ?>
            <a href="<?= BASE_URL ?>dashboard/dokter.php" class="nav-link <?= $current == 'dokter.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i><span class="menu-text">Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>pages/pasien/view.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'view.php') ? 'active' : '' ?>">
                <i class="bi bi-person-lines-fill"></i><span class="menu-text">Lihat Pasien</span>
            </a>
            <a href="<?= BASE_URL ?>pages/kartu_kesehatan/view.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'kartu_kesehatan') ? 'active' : '' ?>">
                <i class="bi bi-card-list"></i><span class="menu-text">Lihat Kartu</span>
            </a>
            <a href="<?= BASE_URL ?>pages/obat/view.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'obat') ? 'active' : '' ?>">
                <i class="bi bi-capsule"></i><span class="menu-text">Lihat Obat</span>
            </a>
            <a href="<?= BASE_URL ?>pages/ruang/view.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'ruang') ? 'active' : '' ?>">
                <i class="bi bi-door-open"></i><span class="menu-text">Lihat Ruang</span>
            </a>
            <a href="<?= BASE_URL ?>pages/rekam_medis/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'rekam_medis') ? 'active' : '' ?>">
                <i class="bi bi-journal-medical"></i><span class="menu-text">Input Rekam Medis</span>
            </a>
        <?php endif; ?>
    </div>

</div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const toggleIcon = document.getElementById('toggleIcon');

        // Set status dari localStorage saat halaman dimuat
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed) {
            sidebar.classList.add('collapsed');
            toggleIcon.classList.replace('bi-chevron-left', 'bi-chevron-right');
        } else {
            toggleIcon.classList.replace('bi-chevron-right', 'bi-chevron-left');
        }

        // Event saat tombol diklik
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            const isNowCollapsed = sidebar.classList.contains('collapsed');

            // Ganti ikon dan simpan status
            toggleIcon.classList.replace(
                isNowCollapsed ? 'bi-chevron-left' : 'bi-chevron-right',
                isNowCollapsed ? 'bi-chevron-right' : 'bi-chevron-left'
            );
            localStorage.setItem('sidebarCollapsed', isNowCollapsed);
        });
    });
</script>