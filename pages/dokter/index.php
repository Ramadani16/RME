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

// Ambil data dokter
$stmt = $conn->query("SELECT * FROM dokter ORDER BY created_at DESC");
$dokter = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php ob_end_flush(); ?>

<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-person-badge me-2"></i>Data Dokter</h3>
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
                    <button class="btn btn-primary" id="tambahDokterBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Dokter
                    </button>
                </div>
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-primary">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Nama</th>
                            <th>Spesialis</th>
                            <th>No HP</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($dokter) > 0): ?>
                            <?php foreach ($dokter as $i => $d): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($d['nama']) ?></td>
                                    <td><?= htmlspecialchars($d['spesialis']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($d['no_hp']) ?></td>
                                    <td><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning editDokterBtn"
                                            data-id="<?= $d['id'] ?>"
                                            data-nama="<?= htmlspecialchars($d['nama']) ?>"
                                            data-spesialis="<?= htmlspecialchars($d['spesialis']) ?>"
                                            data-no_hp="<?= htmlspecialchars($d['no_hp']) ?>">
                                            <i class="bi bi-pencil-fill"></i>

                                        </button>
                                        <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger deleteDokterBtn" data-id="<?= $d['id'] ?>" data-nama="<?= htmlspecialchars($d['nama']) ?>"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data dokter.</td>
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
    document.getElementById('tambahDokterBtn').addEventListener('click', () => {
        Swal.fire({
            title: 'Tambah Dokter Baru',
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
                <label for="nama">Nama</label>
                <input type="text" id="nama" class="swal2-input-custom" placeholder="Masukkan nama dokter">
            </div>
            <div class="swal2-form-group">
                <label for="spesialis">Spesialis</label>
                <input type="text" id="spesialis" class="swal2-input-custom" placeholder="Contoh: Umum, Gigi">
            </div>
            <div class="swal2-form-group">
                <label for="no_hp">No HP</label>
                <input type="text" id="no_hp" class="swal2-input-custom" placeholder="08xxxx">
            </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            focusConfirm: false,
            preConfirm: () => {
                const nama = document.getElementById('nama').value.trim();
                const spesialis = document.getElementById('spesialis').value.trim();
                const no_hp = document.getElementById('no_hp').value.trim();

                if (!nama || !spesialis || !no_hp) {
                    Swal.showValidationMessage('Semua field wajib diisi');
                    return false;
                }

                return fetch('proses_tambah.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            nama,
                            spesialis,
                            no_hp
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
                    text: 'Dokter berhasil ditambahkan.'
                }).then(() => location.reload());
            }
        });
    });

    // Hapus dokter pakai SweetAlert2

    document.querySelectorAll('.deleteDokterBtn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            const id = btn.dataset.id;
            const nama = btn.dataset.nama;

            Swal.fire({
                title: 'Hapus Dokter?',
                html: `Data dokter <strong>${nama}</strong> akan dihapus!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`hapus.php?id=${id}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Terhapus!', data.message, 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Gagal!', data.message, 'error');
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error!', 'Terjadi kesalahan saat menghapus.', 'error');
                        });
                }
            });
        });
    });


    document.querySelectorAll('.editDokterBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const nama = btn.dataset.nama;
            const spesialis = btn.dataset.spesialis;
            const no_hp = btn.dataset.no_hp;

            Swal.fire({
                title: 'Edit Dokter',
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
                    <label for="edit_nama">Nama</label>
                    <input type="text" id="edit_nama" class="swal2-input-custom" value="${nama}" placeholder="Nama Dokter">
                </div>
                <div class="swal2-form-group">
                    <label for="edit_spesialis">Spesialis</label>
                    <input type="text" id="edit_spesialis" class="swal2-input-custom" value="${spesialis}" placeholder="Spesialis">
                </div>
                <div class="swal2-form-group">
                    <label for="edit_no_hp">No HP</label>
                    <input type="text" id="edit_no_hp" class="swal2-input-custom" value="${no_hp}" placeholder="No HP">
                </div>
            `,
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    const nama = document.getElementById('edit_nama').value.trim();
                    const spesialis = document.getElementById('edit_spesialis').value.trim();
                    const no_hp = document.getElementById('edit_no_hp').value.trim();

                    if (!nama || !spesialis || !no_hp) {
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
                                nama,
                                spesialis,
                                no_hp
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
                        text: 'Data dokter berhasil diperbarui.'
                    }).then(() => location.reload());
                }
            });
        });
    });
</script>

<?php include '../../includes/footer.php'; ?>