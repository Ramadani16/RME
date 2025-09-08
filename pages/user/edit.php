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

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    echo "<div class='alert alert-danger m-4'>User tidak ditemukan.</div>";
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $role = $_POST['role'];

    if (empty($username) || empty($nama_lengkap) || empty($role)) {
        $errors[] = "Semua field wajib diisi.";
    } else {
        // Cek username unik (kecuali dirinya sendiri)
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $id]);

        if ($stmt->rowCount() > 0) {
            $errors[] = "Username sudah digunakan oleh user lain.";
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?");
            if ($stmt->execute([$username, $nama_lengkap, $role, $id])) {
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Gagal menyimpan perubahan.";
            }
        }
    }
}
?>
<?php ob_end_flush(); ?>

<div class="content">
    <div class="container py-4 d-flex justify-content-center">
        <div class="card shadow border-0 rounded-4 w-100" style="max-width: 100%;">
            <div class="card-body px-4 py-4">
                <h4 class="mb-4 text-primary text-center">
                    <i class="bi bi-pencil-square me-2"></i>Edit User
                </h4>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?= implode('<br>', $errors) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-person-fill me-1"></i> Username</label>
                        <input type="text" name="username" class="form-control rounded-3 shadow-sm" value="<?= htmlspecialchars($user['username']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-card-text me-1"></i> Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control rounded-3 shadow-sm" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-person-badge-fill me-1"></i> Role</label>
                        <select name="role" class="form-select rounded-3 shadow-sm" required>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="startup" <?= $user['role'] === 'startup' ? 'selected' : '' ?>>Startup</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary rounded-pill">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning rounded-pill">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>