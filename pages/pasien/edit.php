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

$stmt = $conn->prepare("SELECT * FROM pasien WHERE id = ?");
$stmt->execute([$id]);
$pasien = $stmt->fetch();

if (!$pasien) {
    echo "<div class='alert alert-danger m-4'>Data tidak ditemukan.</div>";
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $no_hp = trim($_POST['no_hp']);

    if (!$nik || !$nama || !$jenis_kelamin || !$tanggal_lahir || !$no_hp) {
        $errors[] = "Semua field wajib diisi.";
    } else {
        $stmt = $conn->prepare("UPDATE pasien SET nik = ?, nama = ?, jenis_kelamin = ?, tanggal_lahir = ?, no_hp = ? WHERE id = ?");
        if ($stmt->execute([$nik, $nama, $jenis_kelamin, $tanggal_lahir, $no_hp, $id])) {
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Gagal mengupdate data.";
        }
    }
}
?>
<?php ob_end_flush(); ?>
<div class="content">
    <div class="container py-1 d-flex justify-content-center">
        <div class="card shadow border-0 rounded-4 w-100" style="max-width: 100%;">
            <div class="card-body px-4 py-4">
                <h4 class="mb-4 text-warning text-center">
                    <i class="bi bi-pencil-square me-2"></i>Edit Pasien
                </h4>

                <?php if ($errors): ?>
                    <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" value="<?= htmlspecialchars($pasien['nik']) ?>" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($pasien['nama']) ?>" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select rounded-3" required>
                            <option value="L" <?= $pasien['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= $pasien['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?= $pasien['tanggal_lahir'] ?>" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" value="<?= htmlspecialchars($pasien['no_hp']) ?>" class="form-control rounded-3" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary rounded-pill">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning rounded-pill">
                            <i class="bi bi-save me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
