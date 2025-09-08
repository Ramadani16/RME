<?php
ob_start();
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dokter') {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

$stmt = $conn->query("SELECT * FROM obat ORDER BY nama_obat ASC");
$obat = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php ob_end_flush(); ?>
<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-capsule-pill me-2"></i>Data Obat</h3>
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 me-2"></i>
                    <?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>#</th>
                            <th>Nama Obat</th>
                            <th>Stok</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($obat as $i => $o): ?>
                            <tr>
                                <td class="text-center"><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($o['nama_obat']) ?></td>
                                <td class="text-center"><?= $o['stok'] ?></td>
                                <td><?= htmlspecialchars($o['keterangan']) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info text-white view-obat-btn"
                                        data-nama="<?= htmlspecialchars($o['nama_obat']) ?>"
                                        data-stok="<?= $o['stok'] ?>"
                                        data-keterangan="<?= htmlspecialchars($o['keterangan']) ?>">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($obat) === 0): ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data obat.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="container mt-4 mb-4">
        <div class="">
            <div class="card-body text-end py-3 pe-4">
                <small class="text-muted">&copy; <?= date('Y') ?> Didi Purwadi - Sistem Rekam Medis | All rights reserved.</small>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 & Script View Obat -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.view-obat-btn').forEach(button => {
        button.addEventListener('click', () => {
            const nama = button.dataset.nama;
            const stok = button.dataset.stok;
            const keterangan = button.dataset.keterangan;

            Swal.fire({
                title: `<div style="display:flex; align-items:center; flex-direction:column;">
    <img src="https://cdn-icons-png.flaticon.com/512/9790/9790561.png" width="80" style="margin-bottom:10px;" />
    <h4 style="margin:0;">Nama Obat</h4>
</div>`,

                html: `
                    <div style="text-align:left; font-size:15px; padding:0 10px;">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr><td style="padding:6px 0;"><strong>Nama Obat</strong></td><td>: ${nama}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>Stok</strong></td><td>: ${stok}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>Keterangan</strong></td><td>: ${keterangan || '-'}</td></tr>
                        </table>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                width: 500,
                background: '#ffffff',
                backdrop: `rgba(0, 0, 0, 0.6)`,
                customClass: {
                    popup: 'swal-wide'
                },
            });
        });
    });
</script>

<?php include '../../includes/footer.php'; ?>