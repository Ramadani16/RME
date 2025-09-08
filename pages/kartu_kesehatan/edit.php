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

$stmt = $conn->prepare("SELECT * FROM kartu_kesehatan WHERE id = ?");
$stmt->execute([$id]);
$kartu = $stmt->fetch();

if (!$kartu) {
    echo "<div class='alert alert-danger m-4'>Data tidak ditemukan.</div>";
    exit;
}

$pasien = $conn->query("SELECT id, nama FROM pasien ORDER BY nama ASC")->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pasien_id = $_POST['pasien_id'];
    $no_kartu = trim($_POST['no_kartu']);
    $jenis_kartu = trim($_POST['jenis_kartu']);
    $berlaku_hingga = $_POST['berlaku_hingga'];

    if (!$pasien_id || !$no_kartu || !$jenis_kartu || !$berlaku_hingga) {
        $errors[] = "Semua field wajib diisi.";
    } else {
        $stmt = $conn->prepare("UPDATE kartu_kesehatan SET pasien_id = ?, no_kartu = ?, jenis_kartu = ?, berlaku_hingga = ? WHERE id = ?");
        if ($stmt->execute([$pasien_id, $no_kartu, $jenis_kartu, $berlaku_hingga, $id])) {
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
        <div class="card shadow border-0 rounded-4 w-100" style="max-width: 100;">
            <div class="card-body px-4 py-4">
                <h4 class="mb-4 text-warning text-center"><i class="bi bi-pencil-square me-2"></i>Edit Kartu Kesehatan</h4>

                <?php if ($errors): ?>
                    <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pasien</label>
                        <select name="pasien_id" class="form-select rounded-3" required>
                            <?php foreach ($pasien as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= $p['id'] == $kartu['pasien_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Kartu</label>
                        <input type="text" name="no_kartu" value="<?= htmlspecialchars($kartu['no_kartu']) ?>" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kartu</label>
                        <select name="jenis_kartu" class="form-select rounded-3" required>
                            <?php
                            $jenis_list = ['BPJS', 'KIS', 'Asuransi Lain', 'Umum'];
                            foreach ($jenis_list as $jenis):
                            ?>
                                <option value="<?= $jenis ?>" <?= $kartu['jenis_kartu'] === $jenis ? 'selected' : '' ?>>
                                    <?= $jenis ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Berlaku Hingga</label>
                        <input type="date" name="berlaku_hingga" value="<?= $kartu['berlaku_hingga'] ?>" class="form-control rounded-3" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary rounded-pill"><i class="bi bi-arrow-left me-1"></i> Batal</a>
                        <button type="submit" class="btn btn-warning rounded-pill"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
