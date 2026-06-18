<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT * FROM pelanggan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Pelanggan</h3>
    </div>
    <div class="card-body">
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div style="margin-bottom: 1.5rem; background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #e9ecef;">
            <h4 class="mb-3">Tambah Pelanggan Baru</h4>
            <form action="proses_pelanggan.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="d-flex" style="gap: 1rem; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Status Pelanggan</label>
                        <select name="status_pelanggan" class="form-control" required>
                            <option value="Baru">Baru</option>
                            <option value="Tetap">Tetap</option>
                            <option value="Utama">Utama</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Prioritas (Angka)</label>
                        <input type="number" name="prioritas_pelanggan" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label class="form-label">Jarak (Km)</label>
                        <input type="number" step="0.01" name="jarak" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Jarak (Km)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_pelanggan'] ?></td>
                        <td><?= $row['no_hp'] ?></td>
                        <td><?= $row['alamat'] ?></td>
                        <td>
                            <?php 
                                $badge = 'secondary';
                                if($row['status_pelanggan'] == 'Utama') $badge = 'primary';
                                else if($row['status_pelanggan'] == 'Tetap') $badge = 'success';
                            ?>
                            <span class="badge badge-<?= $badge ?>"><?= $row['status_pelanggan'] ?></span>
                        </td>
                        <td><?= $row['prioritas_pelanggan'] ?></td>
                        <td><?= $row['jarak'] ?></td>
                        <td>
                            <div class="d-flex" style="gap: 0.5rem; flex-wrap: wrap;">
                                <?php if($_SESSION['role'] == 'pemilik'): ?>
                                    <a href="edit_pelanggan.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <?php else: ?>
                                    <a href="edit_pelanggan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <?php endif; ?>
                                <button onclick="confirmDelete('proses_pelanggan.php?action=delete&id=<?= $row['id'] ?>')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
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
