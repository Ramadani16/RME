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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" id="tambahObatBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Obat
                    </button>
                </div>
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
                                    <a href="#" class="btn btn-sm btn-warning edit-obat-btn"
                                        data-id="<?= $o['id'] ?>"
                                        data-nama="<?= htmlspecialchars($o['nama_obat']) ?>"
                                        data-stok="<?= $o['stok'] ?>"
                                        data-keterangan="<?= htmlspecialchars($o['keterangan']) ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-danger hapus-obat-btn" data-id="<?= $o['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('tambahObatBtn').addEventListener('click', () => {
        Swal.fire({
            title: 'Tambah Obat Baru',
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
                <label for="nama_obat">Nama Obat</label>
                <input type="text" id="nama_obat" class="swal2-input-custom" placeholder="Masukkan nama obat">
            </div>
            <div class="swal2-form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" class="swal2-input-custom" placeholder="Jumlah stok">
            </div>
            <div class="swal2-form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" class="swal2-input-custom" placeholder="Deskripsi obat">
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            focusConfirm: false,
            preConfirm: () => {
                const nama_obat = document.getElementById('nama_obat').value.trim();
                const stok = document.getElementById('stok').value.trim();
                const keterangan = document.getElementById('keterangan').value.trim();

                if (!nama_obat || !stok || !keterangan) {
                    Swal.showValidationMessage('Semua field wajib diisi');
                    return false;
                }

                return fetch('proses_tambah.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            nama_obat,
                            stok,
                            keterangan
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message || 'Gagal menyimpan');
                        return data;
                    })
                    .catch(err => {
                        Swal.showValidationMessage(`Error: ${err.message}`);
                    });
            }
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data obat berhasil ditambahkan.'
                }).then(() => location.reload());
            }
        });
    });

    document.querySelectorAll('.edit-obat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const nama_obat = btn.dataset.nama;
            const stok = btn.dataset.stok;
            const keterangan = btn.dataset.keterangan;

            Swal.fire({
                title: 'Edit Obat',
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
                    <label for="edit_nama">Nama Obat</label>
                    <input type="text" id="edit_nama" class="swal2-input-custom" value="${nama_obat}">
                </div>
                <div class="swal2-form-group">
                    <label for="edit_stok">Stok</label>
                    <input type="number" id="edit_stok" class="swal2-input-custom" value="${stok}">
                </div>
                <div class="swal2-form-group">
                    <label for="edit_keterangan">Keterangan</label>
                    <input type="text" id="edit_keterangan" class="swal2-input-custom" value="${keterangan}">
                </div>
            `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    const nama = document.getElementById('edit_nama').value.trim();
                    const stok = document.getElementById('edit_stok').value.trim();
                    const ket = document.getElementById('edit_keterangan').value.trim();

                    if (!nama || !stok || !ket) {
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
                                nama_obat: nama,
                                stok,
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



    document.querySelectorAll('.hapus-obat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data obat akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('hapus.php?id=' + id)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success')
                                    .then(() => location.reload());
                            } else {
                                Swal.fire('Gagal!', data.message || 'Gagal menghapus.', 'error');
                            }
                        });
                }
            });
        });
    });
</script>




<?php include '../../includes/footer.php'; ?>