<?php
ob_start();
session_start();

// Hanya admin dan dokter yang boleh mengakses
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'dokter'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// Ambil semua data rekam medis dengan JOIN
$sql = "SELECT rm.*, 
            p.nama AS nama_pasien, 
            d.nama AS nama_dokter,
            o.nama_obat,
            r.nama_ruang
        FROM rekam_medis rm
        JOIN pasien p ON rm.pasien_id = p.id
        JOIN dokter d ON rm.dokter_id = d.id
        LEFT JOIN obat o ON rm.obat_id = o.id
        LEFT JOIN ruang r ON rm.ruang_id = r.id
        ORDER BY rm.tanggal_kunjungan DESC";

$stmt = $conn->query($sql);
$rekam_medis = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php ob_end_flush(); ?>

<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-journal-text me-2"></i>Data Rekam Medis</h3>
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
            <div class="card-body table-responsive">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" id="tambahRekamBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Rekam
                    </button>

                </div>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <th>Tindakan</th>
                            <th>Obat</th>
                            <th>Ruang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rekam_medis) > 0): ?>
                            <?php foreach ($rekam_medis as $i => $rm): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td class="text-center"><?= date('d M Y', strtotime($rm['tanggal_kunjungan'])) ?></td>
                                    <td><?= htmlspecialchars($rm['nama_pasien']) ?></td>
                                    <td><?= htmlspecialchars($rm['nama_dokter']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($rm['keluhan'])) ?></td>
                                    <td><?= nl2br(htmlspecialchars($rm['diagnosa'])) ?></td>
                                    <td><?= nl2br(htmlspecialchars($rm['tindakan'])) ?></td>
                                    <td class="text-center"><?= $rm['nama_obat'] ?? '-' ?></td>
                                    <td class="text-center"><?= $rm['nama_ruang'] ?? '-' ?></td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-warning edit-rekam-btn" data-id="<?= $rm['id'] ?>"><i class="bi bi-pencil-square"></i></a>
                                        <a href="#" class="btn btn-sm btn-danger hapus-rekam-btn" data-id="<?= $rm['id'] ?>"><i class="bi bi-trash"></i></a>
                                        <a href="<?= BASE_URL ?>pages/rekam_medis/cetak.php?id=<?= $rm['id'] ?>"
                                            target="_blank"
                                            class="btn btn-sm btn-success">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center">Belum ada data rekam medis.</td>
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
    const dataRekamMedis = {
        pasien: <?= json_encode($conn->query("SELECT id, nama FROM pasien")->fetchAll(PDO::FETCH_ASSOC)) ?>,
        dokter: <?= json_encode($conn->query("SELECT id, nama FROM dokter")->fetchAll(PDO::FETCH_ASSOC)) ?>,
        obat: <?= json_encode($conn->query("SELECT id, nama_obat FROM obat")->fetchAll(PDO::FETCH_ASSOC)) ?>,
        ruang: <?= json_encode($conn->query("SELECT id, nama_ruang FROM ruang")->fetchAll(PDO::FETCH_ASSOC)) ?>,
    };
</script>
<script>
    document.getElementById('tambahRekamBtn').addEventListener('click', () => {
        const generateOptions = (list, label) => list.map(item => `<option value="${item.id}">${item[label]}</option>`).join('');

        Swal.fire({
            title: 'Tambah Rekam Medis',
            html: `
    <style>
        .swal2-flex-container {
            display: flex;
            gap: 10px;
        }
        .swal2-col {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .swal2-input-custom {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 10px;
        }
    </style>

    <div class="swal2-flex-container">
        <div class="swal2-col">
            <select id="pasien" class="swal2-input-custom">
                <option value="">Pilih Pasien</option>
                ${generateOptions(dataRekamMedis.pasien, 'nama')}
            </select>
            <select id="dokter" class="swal2-input-custom">
                <option value="">Pilih Dokter</option>
                ${generateOptions(dataRekamMedis.dokter, 'nama')}
            </select>
            <textarea id="keluhan" class="swal2-input-custom" placeholder="Keluhan"></textarea>
        </div>
        <div class="swal2-col">
            <textarea id="diagnosa" class="swal2-input-custom" placeholder="Diagnosa"></textarea>
            <textarea id="tindakan" class="swal2-input-custom" placeholder="Tindakan"></textarea>
            <select id="obat" class="swal2-input-custom">
                <option value="">Pilih Obat</option>
                ${generateOptions(dataRekamMedis.obat, 'nama_obat')}
            </select>
            <select id="ruang" class="swal2-input-custom">
                <option value="">Pilih Ruang</option>
                ${generateOptions(dataRekamMedis.ruang, 'nama_ruang')}
            </select>
        </div>
    </div>
`,
            confirmButtonText: 'Simpan',
            showCancelButton: true,
            preConfirm: () => {
                const pasien_id = document.getElementById('pasien').value;
                const dokter_id = document.getElementById('dokter').value;
                const keluhan = document.getElementById('keluhan').value.trim();
                const diagnosa = document.getElementById('diagnosa').value.trim();
                const tindakan = document.getElementById('tindakan').value.trim();
                const obat_id = document.getElementById('obat').value;
                const ruang_id = document.getElementById('ruang').value;

                if (!pasien_id || !dokter_id || !keluhan || !diagnosa || !tindakan) {
                    Swal.showValidationMessage('Field yang wajib tidak boleh kosong');
                    return false;
                }

                return fetch('proses_tambah.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            pasien_id,
                            dokter_id,
                            keluhan,
                            diagnosa,
                            tindakan,
                            obat_id,
                            ruang_id
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message);
                        return data;
                    })
                    .catch(err => Swal.showValidationMessage(`Gagal: ${err.message}`));
            }
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire('Berhasil!', 'Rekam medis berhasil ditambahkan.', 'success')
                    .then(() => location.reload());
            }
        });
    });


    function generateOptions(data, key, selectedId = null) {
        return data.map(item => {
            const selected = item.id == selectedId ? 'selected' : '';
            return `<option value="${item.id}" ${selected}>${item[key]}</option>`;
        }).join('');
    }

    // Tombol edit
    document.querySelectorAll('.edit-rekam-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;

            const res = await fetch('get_data.php?id=' + id);
            const {
                data,
                pasien,
                dokter,
                obat,
                ruang
            } = await res.json();

            Swal.fire({
                title: 'Edit Rekam Medis',
                html: `
                <style>
                    .swal2-flex-container {
                        display: flex; gap: 10px;
                    }
                    .swal2-col {
                        flex: 1; display: flex; flex-direction: column;
                    }
                    .swal2-input-custom {
                        width: 100%; padding: 10px; border: 1px solid #ccc;
                        border-radius: 6px; margin-bottom: 10px;
                    }
                </style>
                <div class="swal2-flex-container">
                    <div class="swal2-col">
                        <select id="pasien" class="swal2-input-custom">
                            ${generateOptions(pasien, 'nama', data.pasien_id)}
                        </select>
                        <select id="dokter" class="swal2-input-custom">
                            ${generateOptions(dokter, 'nama', data.dokter_id)}
                        </select>
                        <textarea id="keluhan" class="swal2-input-custom" placeholder="Keluhan">${data.keluhan}</textarea>
                    </div>
                    <div class="swal2-col">
                        <textarea id="diagnosa" class="swal2-input-custom" placeholder="Diagnosa">${data.diagnosa}</textarea>
                        <textarea id="tindakan" class="swal2-input-custom" placeholder="Tindakan">${data.tindakan}</textarea>
                        <select id="obat" class="swal2-input-custom">
                            ${generateOptions(obat, 'nama_obat', data.obat_id)}
                        </select>
                        <select id="ruang" class="swal2-input-custom">
                            ${generateOptions(ruang, 'nama_ruang', data.ruang_id)}
                        </select>
                    </div>
                </div>`,
                showCancelButton: true,
                confirmButtonText: 'Update',
                preConfirm: () => {
                    const payload = {
                        id,
                        pasien_id: document.getElementById('pasien').value,
                        dokter_id: document.getElementById('dokter').value,
                        keluhan: document.getElementById('keluhan').value,
                        diagnosa: document.getElementById('diagnosa').value,
                        tindakan: document.getElementById('tindakan').value,
                        obat_id: document.getElementById('obat').value,
                        ruang_id: document.getElementById('ruang').value,
                    };

                    if (!payload.pasien_id || !payload.dokter_id || !payload.keluhan || !payload.diagnosa || !payload.tindakan) {
                        Swal.showValidationMessage('Semua field wajib diisi!');
                        return false;
                    }

                    return fetch('proses_edit.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(payload)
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
            }).then(res => {
                if (res.isConfirmed) {
                    Swal.fire('Berhasil', 'Data rekam medis diperbarui!', 'success').then(() => location.reload());
                }
            });
        });
    });


    document.querySelectorAll('.hapus-rekam-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data tidak bisa dikembalikan setelah dihapus!',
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
                                Swal.fire('Berhasil', 'Data telah dihapus.', 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Gagal', data.message, 'error');
                            }
                        })
                        .catch(err => {
                            Swal.fire('Error', err.message, 'error');
                        });
                }
            });
        });
    });
</script>


<?php include '../../includes/footer.php'; ?>