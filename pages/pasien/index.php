<?php
ob_start();
session_start();

// Hanya admin yang bisa mengakses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" id="tambahPasienBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pasien
                    </button>
                </div>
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
                                        <button class="btn btn-sm btn-warning editPasienBtn"
                                            data-id="<?= $p['id'] ?>"
                                            data-nik="<?= htmlspecialchars($p['nik']) ?>"
                                            data-nama="<?= htmlspecialchars($p['nama']) ?>"
                                            data-jenis_kelamin="<?= htmlspecialchars($p['jenis_kelamin']) ?>"
                                            data-tanggal_lahir="<?= htmlspecialchars($p['tanggal_lahir']) ?>"
                                            data-no_hp="<?= htmlspecialchars($p['no_hp']) ?>">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>


                                        <button class="btn btn-sm btn-danger deletePasienBtn"
                                            data-id="<?= $p['id'] ?>"
                                            data-nama="<?= htmlspecialchars($p['nama']) ?>">
                                            <i class="bi bi-trash-fill"></i>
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
<script>
    document.getElementById('tambahPasienBtn')?.addEventListener('click', () => {
        Swal.fire({
            title: 'Tambah Pasien ',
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
                .swal2-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 16px;
                }
            </style>

            <div class="swal2-form-group">
                <label for="nik">NIK</label>
                <input type="text" id="nik" class="swal2-input-custom" placeholder="Masukkan NIK">
            </div>
            <div class="swal2-form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" class="swal2-input-custom" placeholder="Masukkan nama pasien">
            </div>
            <div class="swal2-form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" class="swal2-input-custom">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div class="swal2-grid">
                <div class="swal2-form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" class="swal2-input-custom">
                </div>
                <div class="swal2-form-group">
                    <label for="no_hp">No HP</label>
                    <input type="text" id="no_hp" class="swal2-input-custom" placeholder="08xxxx">
                </div>
            </div>

        `,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            focusConfirm: false,
            preConfirm: () => {
                const nik = document.getElementById('nik').value.trim();
                const nama = document.getElementById('nama').value.trim();
                const jenis_kelamin = document.getElementById('jenis_kelamin').value;
                const tanggal_lahir = document.getElementById('tanggal_lahir').value;
                const no_hp = document.getElementById('no_hp').value.trim();

                if (!nik || !nama || !jenis_kelamin || !tanggal_lahir || !no_hp) {
                    Swal.showValidationMessage('Semua field wajib diisi');
                    return false;
                }

                return fetch('proses_tambah.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            nik,
                            nama,
                            jenis_kelamin,
                            tanggal_lahir,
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
                    text: 'Pasien berhasil ditambahkan.'
                }).then(() => location.reload());
            }
        });
    });
    document.querySelectorAll('.editPasienBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const nik = btn.dataset.nik;
            const nama = btn.dataset.nama;
            const jenis_kelamin = btn.dataset.jenis_kelamin;
            const tanggal_lahir = btn.dataset.tanggal_lahir;
            const no_hp = btn.dataset.no_hp;

            Swal.fire({
                title: 'Edit Pasien',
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
                    .swal2-grid {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 16px;
                    }
                </style>

                <div class="swal2-form-group">
                    <label for="edit_nik">NIK</label>
                    <input type="text" id="edit_nik" class="swal2-input-custom" value="${nik}" placeholder="Masukkan NIK">
                </div>
                <div class="swal2-form-group">
                    <label for="edit_nama">Nama</label>
                    <input type="text" id="edit_nama" class="swal2-input-custom" value="${nama}" placeholder="Masukkan nama pasien">
                </div>
                <div class="swal2-form-group">
                    <label for="edit_jenis_kelamin">Jenis Kelamin</label>
                    <select id="edit_jenis_kelamin" class="swal2-input-custom">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" ${jenis_kelamin === 'L' ? 'selected' : ''}>Laki-laki</option>
                        <option value="P" ${jenis_kelamin === 'P' ? 'selected' : ''}>Perempuan</option>
                    </select>
                </div>
                <div class="swal2-grid">
                    <div class="swal2-form-group">
                        <label for="edit_tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="edit_tanggal_lahir" class="swal2-input-custom" value="${tanggal_lahir}">
                    </div>
                    <div class="swal2-form-group">
                        <label for="edit_no_hp">No HP</label>
                        <input type="text" id="edit_no_hp" class="swal2-input-custom" value="${no_hp}" placeholder="08xxxx">
                    </div>
                </div>
            `,
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    const nik = document.getElementById('edit_nik').value.trim();
                    const nama = document.getElementById('edit_nama').value.trim();
                    const jenis_kelamin = document.getElementById('edit_jenis_kelamin').value.trim();
                    const tanggal_lahir = document.getElementById('edit_tanggal_lahir').value.trim();
                    const no_hp = document.getElementById('edit_no_hp').value.trim();

                    if (!nik || !nama || !jenis_kelamin || !tanggal_lahir || !no_hp) {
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
                                nik,
                                nama,
                                jenis_kelamin,
                                tanggal_lahir,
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
                        text: 'Data pasien berhasil diperbarui.'
                    }).then(() => location.reload());
                }
            });
        });
    });



    document.querySelectorAll('.deletePasienBtn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            const id = btn.dataset.id;
            const nama = btn.dataset.nama;

            Swal.fire({
                title: 'Hapus Pasien?',
                html: `Data pasien <strong>${nama}</strong> akan dihapus!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus'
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
</script>
<?php include '../../includes/footer.php'; ?>