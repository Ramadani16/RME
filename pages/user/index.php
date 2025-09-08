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

// Ambil data user
$stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php ob_end_flush(); ?>

<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3><i class="bi bi-people me-2"></i>Data User</h3>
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
                    <button class="btn btn-primary" id="tambahUserBtn">
                        <i class="bi bi-person-plus me-1"></i> Tambah User
                    </button>
                </div>
                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-primary">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $i => $user): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($user['username']) ?></td>
                                    <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $user['role'] === 'admin' ? 'success' : 'info' ?>">
                                            <?= ucfirst($user['role']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                                    <td class="text-center">
                                        <!-- Tambahkan tombol Edit dengan ID dinamis -->
                                        <button class="btn btn-sm btn-warning editUserBtn"
                                            data-id="<?= $user['id'] ?>"
                                            data-username="<?= htmlspecialchars($user['username']) ?>"
                                            data-nama="<?= htmlspecialchars($user['nama_lengkap']) ?>"
                                            data-role="<?= $user['role'] ?>">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>


                                        <button class="btn btn-sm btn-danger deleteUserBtn"
                                            data-id="<?= $user['id'] ?>"
                                            data-nama="<?= htmlspecialchars($user['nama_lengkap']) ?>">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data user.</td>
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
    document.getElementById('tambahUserBtn').addEventListener('click', () => {
        Swal.fire({
            title: 'Tambah User',
            html: `
        <style>
            .swal2-form-container {
                display: flex;
                flex-direction: column;
                gap: 15px;
                text-align: left;
            }

            .swal2-form-group {
                display: grid;
                grid-template-columns: 120px 1fr;
                align-items: center;
                gap: 10px;
            }

            .swal2-form-group label {
                font-weight: 500;
                font-size: 0.95em;
            }

            .swal2-input-custom,
            .swal2-select-custom {
                width: 100%;
                padding: 10px 12px;
                font-size: 0.95em;
                border: 1px solid #ccc;
                border-radius: 6px;
                transition: border-color 0.3s;
            }

            .swal2-input-custom:focus,
            .swal2-select-custom:focus {
                border-color: #3b82f6;
                outline: none;
                box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
            }
        </style>

        <div class="swal2-form-container">
            <div class="swal2-form-group">
                <label for="username">Username</label>
                <input type="text" id="username" class="swal2-input-custom" placeholder="Masukkan Username">
            </div>
            <div class="swal2-form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" class="swal2-input-custom" placeholder="Masukkan Nama Lengkap">
            </div>
            <div class="swal2-form-group">
                <label for="password">Password</label>
                <input type="password" id="password" class="swal2-input-custom" placeholder="Masukkan Password">
            </div>
            <div class="swal2-form-group">
                <label for="role">Role</label>
                <select id="role" class="swal2-select-custom">
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="dokter">Dokter</option>
                </select>
            </div>
        </div>
        `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const username = document.getElementById('username').value.trim();
                const nama = document.getElementById('nama_lengkap').value.trim();
                const password = document.getElementById('password').value.trim();
                const role = document.getElementById('role').value.trim();

                if (!username || !nama || !password || !role) {
                    Swal.showValidationMessage('Semua field wajib diisi');
                    return false;
                }

                return fetch('proses_tambah.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            username,
                            nama_lengkap: nama,
                            password,
                            role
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
                    text: 'User berhasil ditambahkan.'
                }).then(() => location.reload());
            }
        });
    });
</script>

<script>
    document.querySelectorAll('.editUserBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const userId = btn.dataset.id;
            const username = btn.dataset.username;
            const nama = btn.dataset.nama;
            const role = btn.dataset.role;

            Swal.fire({
                title: 'Edit User',
                html: `
                <style>
                    .swal2-form-container {
                        display: flex;
                        flex-direction: column;
                        gap: 15px;
                        text-align: left;
                    }

                    .swal2-form-group {
                        display: grid;
                        grid-template-columns: 120px 1fr;
                        align-items: center;
                        gap: 10px;
                    }

                    .swal2-form-group label {
                        font-weight: 500;
                        font-size: 0.95em;
                    }

                    .swal2-input-custom,
                    .swal2-select-custom {
                        width: 100%;
                        padding: 10px 12px;
                        font-size: 0.95em;
                        border: 1px solid #ccc;
                        border-radius: 6px;
                        transition: border-color 0.3s;
                    }

                    .swal2-input-custom:focus,
                    .swal2-select-custom:focus {
                        border-color: #3b82f6;
                        outline: none;
                        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
                    }
                </style>

                <div class="swal2-form-container">
                    <div class="swal2-form-group">
                        <label for="edit_username">Username</label>
                        <input type="text" id="edit_username" class="swal2-input-custom" value="${username}" />
                    </div>
                    <div class="swal2-form-group">
                        <label for="edit_nama">Nama Lengkap</label>
                        <input type="text" id="edit_nama" class="swal2-input-custom" value="${nama}" />
                    </div>
                    <div class="swal2-form-group">
                        <label for="edit_role">Role</label>
                        <select id="edit_role" class="swal2-select-custom">
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" ${role === 'admin' ? 'selected' : ''}>Admin</option>
                            <option value="dokter" ${role === 'doketr' ? 'selected' : ''}>Dokter</option>
                        </select>
                    </div>
                </div>
            `,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    const username = document.getElementById('edit_username').value.trim();
                    const nama = document.getElementById('edit_nama').value.trim();
                    const role = document.getElementById('edit_role').value.trim();

                    if (!username || !nama || !role) {
                        Swal.showValidationMessage('Semua field wajib diisi');
                        return false;
                    }

                    return fetch('proses_edit.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id: userId,
                                username,
                                nama_lengkap: nama,
                                role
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
                        text: 'Perubahan data user berhasil disimpan.'
                    }).then(() => location.reload());
                }
            });
        });
    });
</script>


<script>
    document.querySelectorAll('.deleteUserBtn').forEach(button => {
        button.addEventListener('click', () => {
            const userId = button.dataset.id;
            const userName = button.dataset.nama;

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                html: `<b>${userName}</b> akan dihapus secara permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`hapus.php?id=${userId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus!',
                                    text: data.message || 'User berhasil dihapus.'
                                }).then(() => location.reload());
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: data.message || 'Gagal menghapus user.'
                                });
                            }
                        })
                        .catch(() => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: 'Terjadi kesalahan saat menghapus.'
                            });
                        });
                }
            });
        });
    });
</script>


<?php include '../../includes/footer.php'; ?>