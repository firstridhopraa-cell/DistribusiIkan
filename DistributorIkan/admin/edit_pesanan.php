<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID Pesanan tidak ditemukan!";
    header("Location: kelola_pesanan.php");
    exit();
}

$id_edit = $_GET['id'];
$q_edit = mysqli_query($conn, "SELECT * FROM pesanan WHERE id='$id_edit'");
$d_edit = mysqli_fetch_assoc($q_edit);

if (!$d_edit) {
    $_SESSION['error'] = "Data Pesanan tidak ditemukan!";
    header("Location: kelola_pesanan.php");
    exit();
}

$pelanggan_edit = mysqli_query($conn, "SELECT id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan ASC");
$ikan_edit = mysqli_query($conn, "SELECT id, nama_ikan FROM jenis_ikan ORDER BY nama_ikan ASC");

require_once '../includes/header.php';
?>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Edit Data Pesanan</h3>
    </div>
    <div class="card-body">
        <form action="proses_pesanan.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $d_edit['id'] ?>">
            <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Pelanggan</label>
                    <select name="id_pelanggan" class="form-control" required>
                        <?php while($p = mysqli_fetch_assoc($pelanggan_edit)): ?>
                            <option value="<?= $p['id'] ?>" <?= $p['id']==$d_edit['id_pelanggan']?'selected':'' ?>><?= $p['nama_pelanggan'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Jenis Ikan</label>
                    <select name="id_jenis_ikan" class="form-control" required>
                        <?php while($i = mysqli_fetch_assoc($ikan_edit)): ?>
                            <option value="<?= $i['id'] ?>" <?= $i['id']==$d_edit['id_jenis_ikan']?'selected':'' ?>><?= $i['nama_ikan'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Jumlah (Kg)</label>
                    <input type="number" step="0.01" name="jumlah_pesanan" class="form-control" value="<?= $d_edit['jumlah_pesanan'] ?>" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label class="form-label">Tanggal Pesanan</label>
                    <input type="datetime-local" name="tanggal_pesanan" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($d_edit['tanggal_pesanan'])) ?>" required>
                </div>
            </div>
            
            <h5 class="mt-3 mb-2">Informasi Pembayaran & Status</h5>
            <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Status Pesanan</label>
                    <select name="status_pesanan" class="form-control" required>
                        <option value="Pending" <?= $d_edit['status_pesanan']=='Pending'?'selected':'' ?>>Pending</option>
                        <option value="Diproses" <?= $d_edit['status_pesanan']=='Diproses'?'selected':'' ?>>Diproses</option>
                        <option value="Dikirim" <?= $d_edit['status_pesanan']=='Dikirim'?'selected':'' ?>>Dikirim</option>
                        <option value="Selesai" <?= $d_edit['status_pesanan']=='Selesai'?'selected':'' ?>>Selesai</option>
                        <option value="Batal" <?= $d_edit['status_pesanan']=='Batal'?'selected':'' ?>>Batal</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Status Pembayaran</label>
                    <select name="status_pembayaran" class="form-control" required>
                        <option value="Belum Bayar" <?= $d_edit['status_pembayaran']=='Belum Bayar'?'selected':'' ?>>Belum Bayar</option>
                        <option value="Tepat Waktu" <?= $d_edit['status_pembayaran']=='Tepat Waktu'?'selected':'' ?>>Tepat Waktu</option>
                        <option value="Terlambat" <?= $d_edit['status_pembayaran']=='Terlambat'?'selected':'' ?>>Terlambat</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Jatuh Tempo</label>
                    <input type="date" name="jatuh_tempo_pembayaran" class="form-control" value="<?= $d_edit['jatuh_tempo_pembayaran'] ?>">
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label class="form-label">Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayar" class="form-control" value="<?= $d_edit['tanggal_bayar'] ?>">
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="kelola_pesanan.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal / Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
