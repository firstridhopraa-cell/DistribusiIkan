<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT ps.*, p.nama_pelanggan, j.nama_ikan 
          FROM pesanan ps 
          JOIN pelanggan p ON ps.id_pelanggan = p.id 
          JOIN jenis_ikan j ON ps.id_jenis_ikan = j.id 
          ORDER BY ps.tanggal_pesanan DESC, ps.id DESC";
$result = mysqli_query($conn, $query);

$pelanggan = mysqli_query($conn, "SELECT id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan ASC");
$ikan = mysqli_query($conn, "SELECT id, nama_ikan FROM jenis_ikan ORDER BY nama_ikan ASC");

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Pesanan</h3>
    </div>
    <div class="card-body">
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div style="margin-bottom: 1.5rem; background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #e9ecef;">
            <h4 class="mb-3">Tambah Pesanan Baru</h4>
            <form action="proses_pesanan.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Pelanggan</label>
                        <select name="id_pelanggan" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php while($p = mysqli_fetch_assoc($pelanggan)): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['nama_pelanggan'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Jenis Ikan</label>
                        <select name="id_jenis_ikan" class="form-control" required>
                            <option value="">-- Pilih Ikan --</option>
                            <?php while($i = mysqli_fetch_assoc($ikan)): ?>
                                <option value="<?= $i['id'] ?>"><?= $i['nama_ikan'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Jumlah (Kg)</label>
                        <input type="number" step="0.01" name="jumlah_pesanan" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Tanggal Pesanan</label>
                        <input type="datetime-local" name="tanggal_pesanan" class="form-control" required>
                    </div>
                </div>
                
                <h5 class="mt-3 mb-2">Informasi Pembayaran & Status</h5>
                <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Status Pesanan</label>
                        <select name="status_pesanan" class="form-control" required>
                            <option value="Pending">Pending</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Dikirim">Dikirim</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Batal">Batal</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="status_pembayaran" class="form-control" required>
                            <option value="Belum Bayar">Belum Bayar</option>
                            <option value="Tepat Waktu">Tepat Waktu</option>
                            <option value="Terlambat">Terlambat</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Jatuh Tempo</label>
                        <input type="date" name="jatuh_tempo_pembayaran" class="form-control">
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pesanan</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tgl Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Ikan</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal_pesanan'])) ?></td>
                        <td><?= $row['nama_pelanggan'] ?></td>
                        <td><?= $row['nama_ikan'] ?></td>
                        <td><?= number_format($row['jumlah_pesanan'], 2) ?> Kg</td>
                        <td>
                            <strong>Total:</strong> Rp <?= number_format($row['total_harga'], 0, ',', '.') ?><br>
                            <small class="text-muted">Harga/kg: Rp <?= number_format($row['harga_satuan'], 0, ',', '.') ?></small>
                        </td>
                        <td>
                            <?php 
                                $b_pesan = 'secondary';
                                if($row['status_pesanan'] == 'Selesai') $b_pesan = 'success';
                                else if($row['status_pesanan'] == 'Pending') $b_pesan = 'warning';
                                else if($row['status_pesanan'] == 'Batal') $b_pesan = 'danger';
                                else $b_pesan = 'primary';
                            ?>
                            <span class="badge badge-<?= $b_pesan ?>"><?= $row['status_pesanan'] ?></span>
                        </td>
                        <td>
                            <?php 
                                $b_bayar = 'secondary';
                                if($row['status_pembayaran'] == 'Tepat Waktu') $b_bayar = 'success';
                                else if($row['status_pembayaran'] == 'Terlambat') $b_bayar = 'danger';
                                else $b_bayar = 'warning';
                            ?>
                            <span class="badge badge-<?= $b_bayar ?>"><?= $row['status_pembayaran'] ?></span>
                        </td>
                        <td>
                            <div class="d-flex" style="gap: 0.5rem; flex-wrap: wrap;">
                                <a href="edit_pesanan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <button onclick="confirmDelete('proses_pesanan.php?action=delete&id=<?= $row['id'] ?>')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>



<?php require_once '../includes/footer.php'; ?>
