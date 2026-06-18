<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT h.*, p.nama_pelanggan, j.nama_ikan, j.harga_jual_default 
          FROM harga_pelanggan h 
          JOIN pelanggan p ON h.id_pelanggan = p.id 
          JOIN jenis_ikan j ON h.id_jenis_ikan = j.id 
          ORDER BY h.id DESC";
$result = mysqli_query($conn, $query);

// For dropdowns
$pelanggan = mysqli_query($conn, "SELECT id, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan ASC");
$ikan = mysqli_query($conn, "SELECT id, nama_ikan, harga_jual_default FROM jenis_ikan ORDER BY nama_ikan ASC");

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Harga Khusus Pelanggan</h3>
    </div>
    <div class="card-body">
        
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Fitur Harga Khusus: Jika pelanggan memiliki harga khusus untuk jenis ikan tertentu, sistem akan menggunakan harga ini saat input pesanan. Jika tidak, akan menggunakan Harga Jual Default.
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div style="margin-bottom: 1.5rem; background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #e9ecef;">
            <h4 class="mb-3">Tambah Harga Khusus</h4>
            <form action="proses_harga_pelanggan.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label class="form-label">Pelanggan</label>
                        <select name="id_pelanggan" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php while($p = mysqli_fetch_assoc($pelanggan)): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['nama_pelanggan'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label class="form-label">Jenis Ikan</label>
                        <select name="id_jenis_ikan" class="form-control" required>
                            <option value="">-- Pilih Ikan --</option>
                            <?php while($i = mysqli_fetch_assoc($ikan)): ?>
                                <option value="<?= $i['id'] ?>"><?= $i['nama_ikan'] ?> (Default: Rp <?= number_format($i['harga_jual_default'],0,',','.') ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Harga Khusus</label>
                        <input type="number" name="harga_khusus" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Harga Khusus</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis Ikan</th>
                        <th>Harga Default</th>
                        <th>Harga Khusus</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_pelanggan'] ?></td>
                        <td><?= $row['nama_ikan'] ?></td>
                        <td>Rp <?= number_format($row['harga_jual_default'], 0, ',', '.') ?></td>
                        <td><strong class="text-success">Rp <?= number_format($row['harga_khusus'], 0, ',', '.') ?></strong></td>
                        <td>
                            <div class="d-flex" style="gap: 0.5rem; flex-wrap: wrap;">
                                <?php if($_SESSION['role'] == 'pemilik'): ?>
                                    <a href="edit_harga_pelanggan.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <?php else: ?>
                                    <a href="edit_harga_pelanggan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <?php endif; ?>
                                <button onclick="confirmDelete('proses_harga_pelanggan.php?action=delete&id=<?= $row['id'] ?>')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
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
