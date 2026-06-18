<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID Harga Khusus tidak ditemukan!";
    header("Location: kelola_harga_pelanggan.php");
    exit();
}

$id_edit = $_GET['id'];
$q_edit = mysqli_query($conn, "SELECT * FROM harga_pelanggan WHERE id='$id_edit'");
$d_edit = mysqli_fetch_assoc($q_edit);

if (!$d_edit) {
    $_SESSION['error'] = "Data Harga Khusus tidak ditemukan!";
    header("Location: kelola_harga_pelanggan.php");
    exit();
}

// Re-fetch dropdowns for edit
$pelanggan_edit = mysqli_query($conn, "SELECT id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan ASC");
$ikan_edit = mysqli_query($conn, "SELECT id, nama_ikan, harga_jual_default FROM jenis_ikan ORDER BY nama_ikan ASC");

require_once '../includes/header.php';
?>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Edit Harga Khusus Pelanggan</h3>
    </div>
    <div class="card-body">
        <form action="proses_harga_pelanggan.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $d_edit['id'] ?>">
            <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 250px;">
                    <label class="form-label">Pelanggan</label>
                    <select name="id_pelanggan" class="form-control" required>
                        <?php while($p = mysqli_fetch_assoc($pelanggan_edit)): ?>
                            <option value="<?= $p['id'] ?>" <?= $p['id']==$d_edit['id_pelanggan']?'selected':'' ?>><?= $p['nama_pelanggan'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 250px;">
                    <label class="form-label">Jenis Ikan</label>
                    <select name="id_jenis_ikan" class="form-control" required>
                        <?php while($i = mysqli_fetch_assoc($ikan_edit)): ?>
                            <option value="<?= $i['id'] ?>" <?= $i['id']==$d_edit['id_jenis_ikan']?'selected':'' ?>><?= $i['nama_ikan'] ?> (Default: Rp <?= number_format($i['harga_jual_default'],0,',','.') ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Harga Khusus</label>
                    <input type="number" name="harga_khusus" class="form-control" value="<?= $d_edit['harga_khusus'] ?>" required>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="kelola_harga_pelanggan.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal / Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
