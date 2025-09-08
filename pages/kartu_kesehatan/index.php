<?php
ob_start();
session_start();

// Hanya admin yang boleh mengakses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" id="tambahKartuBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Kartu
                    </button>
                </div>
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
                                        <button class="btn btn-sm btn-warning editKartuBtn"
                                            data-id="<?= $k['id'] ?>"
                                            data-pasien_id="<?= $k['pasien_id'] ?>"
                                            data-no_kartu="<?= htmlspecialchars($k['no_kartu']) ?>"
                                            data-jenis_kartu="<?= htmlspecialchars($k['jenis_kartu']) ?>"
                                            data-berlaku="<?= htmlspecialchars($k['berlaku_hingga']) ?>">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <button
                                            class="btn btn-sm btn-danger deleteKartuBtn"
                                            data-id="<?= $k['id'] ?>"
                                            data-pasien-id="<?= htmlspecialchars($k['pasien_id']) ?>">
                                            <i class="bi bi-trash"></i>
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
    document.getElementById('tambahKartuBtn').addEventListener('click', () => {
        Swal.fire({
            title: 'Tambah Kartu Baru',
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
        <label for="pasien_id">Pasien</label>
        <select id="pasien_id" class="swal2-input-custom">
          <option disabled selected>-- Pilih Pasien --</option>
        </select>
      </div>
      <div class="swal2-form-group">
        <label for="no_kartu">No Kartu</label>
        <input type="text" id="no_kartu" class="swal2-input-custom" placeholder="Masukkan No Kartu">
      </div>
      <div class="swal2-form-group">
        <label for="jenis_kartu">Jenis Kartu</label>
        <select id="jenis_kartu" class="swal2-input-custom">
          <option disabled selected>-- Pilih Jenis Kartu --</option>
          <option value="BPJS">BPJS</option>
          <option value="KIS">KIS</option>
          <option value="Asuransi Lain">Asuransi Lain</option>
          <option value="Umum">Umum</option>
        </select>
      </div>
      <div class="swal2-form-group">
        <label for="berlaku_hingga">Berlaku Hingga</label>
        <input type="date" id="berlaku_hingga" class="swal2-input-custom">
      </div>
    `,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            focusConfirm: false,
            didOpen: () => {
                fetch('get_pasien.php')
                    .then(res => res.json())
                    .then(data => {
                        const select = document.getElementById('pasien_id');
                        data.forEach(p => {
                            const option = document.createElement('option');
                            option.value = p.id;
                            option.textContent = p.nama;
                            select.appendChild(option);
                        });
                    })
                    .catch(err => {
                        console.error("Gagal ambil pasien:", err);
                    });
            },
            preConfirm: () => {
                const pasien_id = document.getElementById('pasien_id').value;
                const no_kartu = document.getElementById('no_kartu').value.trim();
                const jenis_kartu = document.getElementById('jenis_kartu').value;
                const berlaku_hingga = document.getElementById('berlaku_hingga').value;

                if (!pasien_id || !no_kartu || !jenis_kartu || !berlaku_hingga) {
                    Swal.showValidationMessage('Semua field wajib diisi');
                    return false;
                }

                return fetch('proses_tambah.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            pasien_id,
                            no_kartu,
                            jenis_kartu,
                            berlaku_hingga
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
                    text: 'Kartu berhasil ditambahkan.'
                }).then(() => location.reload());
            }
        });
    });


    document.querySelectorAll('.editKartuBtn').forEach(button => {
        button.addEventListener('click', () => {

            const data = {
                id: button.dataset.id,
                pasien_id: button.dataset.pasien_id,
                no_kartu: button.dataset.no_kartu,
                jenis_kartu: button.dataset.jenis_kartu,
                berlaku_hingga: button.dataset.berlaku
            };
            editKartu(data); // panggil fungsi edit yang sebelumnya sudah kita buat
        });
    });

    function editKartu(data) {
        Swal.fire({
            title: 'Edit Kartu',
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
            <label for="edit_pasien_id">Pasien</label>
            <select id="edit_pasien_id" class="swal2-input-custom">
                <option disabled selected>-- Pilih Pasien --</option>
            </select>
        </div>
        <div class="swal2-form-group">
            <label for="edit_no_kartu">No Kartu</label>
            <input type="text" id="edit_no_kartu" class="swal2-input-custom" value="${data.no_kartu}">
        </div>
        <div class="swal2-form-group">
            <label for="edit_jenis_kartu">Jenis Kartu</label>
            <select id="edit_jenis_kartu" class="swal2-input-custom">
                <option disabled>-- Pilih Jenis Kartu --</option>
                <option value="BPJS">BPJS</option>
                <option value="KIS">KIS</option>
                <option value="Asuransi Lain">Asuransi Lain</option>
                <option value="Umum">Umum</option>
            </select>
        </div>
        <div class="swal2-form-group">
            <label for="edit_berlaku_hingga">Berlaku Hingga</label>
            <input type="date" id="edit_berlaku_hingga" class="swal2-input-custom" value="${data.berlaku_hingga}">
        </div>
        `,
            didOpen: () => {
                fetch('get_pasien.php')
                    .then(res => res.json())
                    .then(pasien => {
                        const select = document.getElementById('edit_pasien_id');
                        pasien.forEach(p => {
                            const option = document.createElement('option');
                            option.value = p.id;
                            option.textContent = p.nama;
                            if (p.id == data.pasien_id) option.selected = true;
                            select.appendChild(option);
                        });

                        // Set selected jenis kartu
                        document.getElementById('edit_jenis_kartu').value = data.jenis_kartu;
                    });
            },
            showCancelButton: true,
            confirmButtonText: 'Update',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const pasien_id = document.getElementById('edit_pasien_id').value;
                const no_kartu = document.getElementById('edit_no_kartu').value.trim();
                const jenis_kartu = document.getElementById('edit_jenis_kartu').value;
                const berlaku_hingga = document.getElementById('edit_berlaku_hingga').value;

                if (!pasien_id || !no_kartu || !jenis_kartu || !berlaku_hingga) {
                    Swal.showValidationMessage('Semua field wajib diisi');
                    return false;
                }

                return fetch('proses_edit.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: data.id,
                            pasien_id,
                            no_kartu,
                            jenis_kartu,
                            berlaku_hingga
                        })
                    })
                    .then(res => res.json())
                    .then(result => {
                        if (!result.success) throw new Error(result.message);
                        return result;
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
                    text: 'Data kartu berhasil diperbarui.'
                }).then(() => location.reload());
            }
        });
    }


    document.querySelectorAll('.deleteKartuBtn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const pasienId = this.dataset.pasienId;

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Data kartu milik Pasien ID ${pasienId} akan dihapus secara permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`hapus.php?id=${id}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: data.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => location.reload());
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: data.message
                                });
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan jaringan atau server.'
                            });
                        });
                }
            });
        });
    });
</script>

<?php include '../../includes/footer.php'; ?>