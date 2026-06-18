<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID Pelanggan tidak ditemukan!";
    header("Location: kelola_pelanggan.php");
    exit();
}

$id_edit = $_GET['id'];
$q_edit = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id='$id_edit'");
$d_edit = mysqli_fetch_assoc($q_edit);

if (!$d_edit) {
    $_SESSION['error'] = "Data Pelanggan tidak ditemukan!";
    header("Location: kelola_pelanggan.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Edit Data Pelanggan</h3>
    </div>
    <div class="card-body">
        <form action="proses_pelanggan.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $d_edit['id'] ?>">
            
            <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($d_edit['nama_pelanggan']) ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($d_edit['no_hp']) ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Status Pelanggan</label>
                    <select name="status_pelanggan" class="form-control" required>
                        <option value="Baru" <?= $d_edit['status_pelanggan']=='Baru'?'selected':'' ?>>Baru</option>
                        <option value="Tetap" <?= $d_edit['status_pelanggan']=='Tetap'?'selected':'' ?>>Tetap</option>
                        <option value="Utama" <?= $d_edit['status_pelanggan']=='Utama'?'selected':'' ?>>Utama</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Prioritas (Angka)</label>
                    <input type="number" name="prioritas_pelanggan" class="form-control" value="<?= $d_edit['prioritas_pelanggan'] ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Jarak (Km)</label>
                    <input type="number" step="0.01" name="jarak" class="form-control" value="<?= $d_edit['jarak'] ?>" required>
                </div>
            </div>
            
            <div class="form-group mt-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($d_edit['alamat']) ?></textarea>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="kelola_pelanggan.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal / Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
