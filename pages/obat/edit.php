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

$stmt = $conn->prepare("SELECT * FROM obat WHERE id = ?");
$stmt->execute([$id]);
$obat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$obat) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_obat = trim($_POST['nama_obat']);
    $stok = (int) $_POST['stok'];
    $keterangan = trim($_POST['keterangan']);

    if ($nama_obat === '') {
        $errors[] = "Nama obat tidak boleh kosong.";
    }

    if ($stok < 0) {
        $errors[] = "Stok tidak boleh negatif.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE obat SET nama_obat = ?, stok = ?, keterangan = ? WHERE id = ?");
        $stmt->execute([$nama_obat, $stok, $keterangan, $id]);
        header("Location: index.php");
        exit;
    }
}
?>
<?php ob_end_flush(); ?>
<div class="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary">
                <i class="bi bi-pencil-square me-2"></i>Edit Obat
            </h3>
        </div>

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">

                <?php if ($errors): ?>
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-4">
                        <label for="nama_obat" class="form-label fw-semibold">Nama Obat</label>
                        <input type="text" name="nama_obat" id="nama_obat" class="form-control rounded-3" value="<?= htmlspecialchars($obat['nama_obat']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control rounded-3" value="<?= $obat['stok'] ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control rounded-3" rows="3"><?= htmlspecialchars($obat['keterangan']) ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-save2 me-1"></i> Update
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
