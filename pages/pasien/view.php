<?php
ob_start();
session_start();

// Hanya admin yang bisa mengakses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'dokter') {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// Ambil data pasien
$stmt = $conn->query("SELECT * FROM pasien ORDER BY created_at DESC");
$pasien = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php ob_end_flush(); ?>
<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-person-lines-fill me-2"></i>Data Pasien</h3>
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

                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-primary">
                        <tr class="text-center">
                            <th>#</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pasien) > 0): ?>
                            <?php foreach ($pasien as $i => $p): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($p['nik']) ?></td>
                                    <td><?= htmlspecialchars($p['nama']) ?></td>
                                    <td class="text-center"><?= $p['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                    <td><?= date('d M Y', strtotime($p['tanggal_lahir'])) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($p['no_hp']) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info text-white view-btn"
                                            data-nama="<?= htmlspecialchars($p['nama']) ?>"
                                            data-nik="<?= htmlspecialchars($p['nik']) ?>"
                                            data-jk="<?= $p['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>"
                                            data-lahir="<?= date('d M Y', strtotime($p['tanggal_lahir'])) ?>"
                                            data-nohp="<?= htmlspecialchars($p['no_hp']) ?>">
                                            <i class="bi bi-eye"></i> Lihat
                                        </button>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data pasien.</td>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<script>
    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', () => {
            const nama = button.dataset.nama;
            const nik = button.dataset.nik;
            const jk = button.dataset.jk;
            const lahir = button.dataset.lahir;
            const nohp = button.dataset.nohp;

            Swal.fire({
                title: `<div style="display:flex; align-items:center; flex-direction:column;">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="80" style="margin-bottom:10px;" />
                        <h4 style="margin:0;">Nama Pasien</h4>
                    </div>`,
                html: `
                    <div style="text-align:left; font-size:15px; padding:0 10px;">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr><td style="padding:6px 0;"><strong>NIK</strong></td><td>: ${nik}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>Jenis Kelamin</strong></td><td>: ${jk}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>Tanggal Lahir</strong></td><td>: ${lahir}</td></tr>
                            <tr><td style="padding:6px 0;"><strong>No HP</strong></td><td>: ${nohp}</td></tr>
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