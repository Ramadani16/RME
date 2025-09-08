<?php
ob_start();
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

$stmt = $conn->query("SELECT * FROM ruang ORDER BY nama_ruang ASC");
$ruang = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php ob_end_flush(); ?>
<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-door-open me-2"></i>Data Ruang</h3>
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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" id="tambahRuangBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Ruang
                    </button>
                </div>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>#</th>
                            <th>Nama Ruang</th>
                            <th>Kapasitas</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ruang as $i => $r): ?>
                            <tr>
                                <td class="text-center"><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($r['nama_ruang']) ?></td>
                                <td class="text-center"><?= $r['kapasitas'] ?></td>
                                <td><?= htmlspecialchars($r['keterangan']) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning edit-ruang-btn"
                                        data-id="<?= $r['id'] ?>"
                                        data-nama="<?= htmlspecialchars($r['nama_ruang']) ?>"
                                        data-kapasitas="<?= $r['kapasitas'] ?>"
                                        data-keterangan="<?= htmlspecialchars($r['keterangan']) ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger hapus-ruang-btn"
                                        data-id="<?= $r['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($ruang) === 0): ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data ruang.</td>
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
    document.getElementById('tambahRuangBtn').addEventListener('click', () => {
        Swal.fire({
            title: 'Tambah Ruang Baru',
            html: `
            <style>
                .swal2-form-group {
                    display: flex;
                    flex-direction: column;
                    margin-bottom: 12px;
                    text-align: left;
                }
                .swal2-form-group label {
                    font-weight: 500;
                    margin-bottom: 5px;
                }
                .swal2-input-custom {
                    padding: 10px;
                    border: 1px solid #ccc;
                    border-radius: 6px;
                }
            </style>
            <div class="swal2-form-group">
                <label for="nama_ruang">Nama Ruang</label>
                <input type="text" id="nama_ruang" class="swal2-input-custom" placeholder="Masukkan nama ruang">
            </div>
            <div class="swal2-form-group">
                <label for="kapasitas">Kapasitas</label>
                <input type="number" id="kapasitas" class="swal2-input-custom" placeholder="Jumlah kapasitas">
            </div>
            <div class="swal2-form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" class="swal2-input-custom" placeholder="Contoh: ruang rawat inap">
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            focusConfirm: false,
            preConfirm: () => {
                const nama_ruang = document.getElementById('nama_ruang').value.trim();
                const kapasitas = document.getElementById('kapasitas').value.trim();
                const keterangan = document.getElementById('keterangan').value.trim();

                if (!nama_ruang || !kapasitas || !keterangan) {
                    Swal.showValidationMessage('Semua field wajib diisi');
                    return false;
                }

                return fetch('proses_tambah.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            nama_ruang,
                            kapasitas,
                            keterangan
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message);
                        return data;
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Error: ${error.message}`);
                    });
            }
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Ruang berhasil ditambahkan.'
                }).then(() => location.reload());
            }
        });
    });


    document.querySelectorAll('.edit-ruang-btn').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const nama_ruang = button.dataset.nama;
            const kapasitas = button.dataset.kapasitas;
            const keterangan = button.dataset.keterangan;

            Swal.fire({
                title: 'Edit Data Ruang',
                html: `
            <style>
                .swal2-form-group {
                    display: flex;
                    flex-direction: column;
                    margin-bottom: 12px;
                    text-align: left;
                }
                .swal2-form-group label {
                    font-weight: 500;
                    margin-bottom: 5px;
                }
                .swal2-input-custom {
                    padding: 10px;
                    border: 1px solid #ccc;
                    border-radius: 6px;
                }
            </style>
            <div class="swal2-form-group">
                <label>Nama Ruang</label>
                <input type="text" id="edit_nama_ruang" class="swal2-input-custom" value="${nama_ruang}">
            </div>
            <div class="swal2-form-group">
                <label>Kapasitas</label>
                <input type="number" id="edit_kapasitas" class="swal2-input-custom" value="${kapasitas}">
            </div>
            <div class="swal2-form-group">
                <label>Keterangan</label>
                <input type="text" id="edit_keterangan" class="swal2-input-custom" value="${keterangan}">
            </div>
            `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Batal',
                focusConfirm: false,
                preConfirm: () => {
                    const nama = document.getElementById('edit_nama_ruang').value.trim();
                    const kapasitas = document.getElementById('edit_kapasitas').value.trim();
                    const ket = document.getElementById('edit_keterangan').value.trim();

                    if (!nama || !kapasitas || !ket) {
                        Swal.showValidationMessage('Semua field wajib diisi');
                        return false;
                    }

                    return fetch('proses_edit.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id,
                                nama_ruang: nama,
                                kapasitas,
                                keterangan: ket
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) throw new Error(data.message);
                            return data;
                        })
                        .catch(err => {
                            Swal.showValidationMessage(`Gagal update: ${err.message}`);
                        });
                }
            }).then(result => {
                if (result.isConfirmed) {
                    Swal.fire('Berhasil!', 'Data berhasil diperbarui.', 'success')
                        .then(() => location.reload());
                }
            });
        });
    });

    // === HAPUS RUANG ===
    document.querySelectorAll('.hapus-ruang-btn').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;

            Swal.fire({
                title: 'Yakin ingin menghapus ruang ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('hapus.php?id=' + id)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Terhapus!', 'Data ruang berhasil dihapus.', 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Gagal!', data.message, 'error');
                            }
                        })
                        .catch(err => Swal.fire('Error', err.message, 'error'));
                }
            });
        });
    });
</script>

<?php include '../../includes/footer.php'; ?>