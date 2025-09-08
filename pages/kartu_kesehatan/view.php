<?php
ob_start();
session_start();

// Hanya admin yang boleh mengakses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dokter') {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// Ambil data kartu kesehatan beserta nama pasien
$sql = "SELECT kk.*, p.nama AS nama_pasien 
        FROM kartu_kesehatan kk
        JOIN pasien p ON kk.pasien_id = p.id
        ORDER BY kk.berlaku_hingga DESC";
$stmt = $conn->query($sql);
$kartu = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php ob_end_flush(); ?>
<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-card-heading me-2"></i>Data Kartu Kesehatan</h3>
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
                            <th>Nama Pasien</th>
                            <th>No Kartu</th>
                            <th>Jenis Kartu</th>
                            <th>Berlaku Hingga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($kartu) > 0): ?>
                            <?php foreach ($kartu as $i => $k): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($k['nama_pasien']) ?></td>
                                    <td><?= htmlspecialchars($k['no_kartu']) ?></td>
                                    <td class="text-center"><?= $k['jenis_kartu'] ?></td>
                                    <td class="text-center"><?= date('d M Y', strtotime($k['berlaku_hingga'])) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info text-white view-btn"
                                            data-nama_pasien="<?= htmlspecialchars($k['nama_pasien']) ?>"
                                            data-no_kartu="<?= htmlspecialchars($k['no_kartu']) ?>"
                                            data-jenis_kartu="<?= htmlspecialchars($k['jenis_kartu']) ?>"
                                            data-berlaku_hingga="<?= date('d M Y', timestamp: strtotime($k['berlaku_hingga'])) ?>"
                                            ?>
                                            <i class="bi bi-eye"></i> Lihat
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data kartu kesehatan.</td>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', () => {
            const nama_pasien = button.dataset.nama_pasien;
            const no_kartu = button.dataset.no_kartu;
            const jenis_kartu = button.dataset.jenis_kartu;
            const berlaku_hingga = button.dataset.berlaku_hingga;

            Swal.fire({
                title: `<div style="display:flex; align-items:center; flex-direction:column;">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="80" style="margin-bottom:10px;" />
                        <h4 style="margin:0;">Nama Pasien</h4>
                    </div>`,
                html: `
                    <div style="text-align:left; font-size:15px; padding:0 10px;">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr><td style="padding:6px 0;"><strong>Nama Pasien</strong></td><td>: ${nama_pasien}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>No Kartu</strong></td><td>: ${no_kartu}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>Jenis Kartur</strong></td><td>: ${jenis_kartu}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>Berlaku Hingga</strong></td><td>: ${berlaku_hingga}</td></tr>
                        </table>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                width: 500,
                background: '#ffffff',
                backdrop: `
                    rgba(0, 0, 0, 0.6)
                `,
                customClass: {
                    popup: 'swal-wide'
                },

            });
        });
    });
</script>

<?php include '../../includes/footer.php'; ?>