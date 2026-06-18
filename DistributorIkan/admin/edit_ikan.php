<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID Jenis Ikan tidak ditemukan!";
    header("Location: kelola_ikan.php");
    exit();
}

$id_edit = $_GET['id'];
$q_edit = mysqli_query($conn, "SELECT * FROM jenis_ikan WHERE id='$id_edit'");
$d_edit = mysqli_fetch_assoc($q_edit);

if (!$d_edit) {
    $_SESSION['error'] = "Data Jenis Ikan tidak ditemukan!";
    header("Location: kelola_ikan.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Edit Data Jenis Ikan</h3>
    </div>
    <div class="card-body">
        <form action="proses_ikan.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $d_edit['id'] ?>">
            <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Nama Ikan</label>
                    <input type="text" name="nama_ikan" class="form-control" value="<?= htmlspecialchars($d_edit['nama_ikan']) ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="<?= htmlspecialchars($d_edit['satuan']) ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" value="<?= $d_edit['harga_beli'] ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Harga Jual Default</label>
                    <input type="number" name="harga_jual_default" class="form-control" value="<?= $d_edit['harga_jual_default'] ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Stok</label>
                    <input type="number" step="0.01" name="stok" class="form-control" value="<?= $d_edit['stok'] ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Daya Tahan (Hari)</label>
                    <input type="number" name="daya_tahan" class="form-control" value="<?= $d_edit['daya_tahan'] ?>" required>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="kelola_ikan.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal / Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
