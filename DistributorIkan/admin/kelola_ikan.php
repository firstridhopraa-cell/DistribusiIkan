<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT * FROM jenis_ikan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Jenis Ikan</h3>
    </div>
    <div class="card-body">
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div style="margin-bottom: 1.5rem; background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #e9ecef;">
            <h4 class="mb-3">Tambah Jenis Ikan</h4>
            <form action="proses_ikan.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Nama Ikan</label>
                        <input type="text" name="nama_ikan" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control" value="Kg" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Harga Jual Default</label>
                        <input type="number" name="harga_jual_default" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Stok</label>
                        <input type="number" step="0.01" name="stok" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 150px;">
                        <label class="form-label">Daya Tahan (Hari)</label>
                        <input type="number" name="daya_tahan" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ikan</th>
                        <th>Satuan</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual Default</th>
                        <th>Stok</th>
                        <th>Daya Tahan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_ikan'] ?></td>
                        <td><?= $row['satuan'] ?></td>
                        <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($row['harga_jual_default'], 0, ',', '.') ?></td>
                        <td><?= number_format($row['stok'], 2) ?></td>
                        <td><?= $row['daya_tahan'] ?> Hari</td>
                        <td>
                            <div class="d-flex" style="gap: 0.5rem; flex-wrap: wrap;">
                                <?php if($_SESSION['role'] == 'pemilik'): ?>
                                    <a href="edit_ikan.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <?php else: ?>
                                    <a href="edit_ikan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <?php endif; ?>
                                <button onclick="confirmDelete('proses_ikan.php?action=delete&id=<?= $row['id'] ?>')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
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
