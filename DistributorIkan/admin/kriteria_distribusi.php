<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_pemilik.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_bobot') {
    $total = 0;
    foreach ($_POST['bobot'] as $b) {
        $total += (float)$b;
    }
    
    // Toleransi float
    if (abs($total - 1.0) > 0.001 && abs($total - 100.0) > 0.001) {
        $_SESSION['error'] = "Total bobot harus bernilai 1.00 atau 100%. Total saat ini: " . $total;
    } else {
        foreach ($_POST['bobot'] as $id => $b) {
            $b = (float)$b;
            mysqli_query($conn, "UPDATE kriteria_distribusi SET bobot='$b' WHERE id='$id'");
        }
        $_SESSION['success'] = "Bobot kriteria berhasil diperbarui.";
    }
    header("Location: kriteria_distribusi.php");
    exit();
}

$query = "SELECT * FROM kriteria_distribusi ORDER BY kode_kriteria ASC";
$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Kriteria Distribusi Pesanan</h3>
    </div>
    <div class="card-body">
        
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Pastikan total bobot dari semua kriteria adalah 1.00. Jika belum 1.00, perhitungan SAW tidak valid.
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <input type="hidden" name="action" value="update_bobot">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Jenis Kriteria</th>
                            <th>Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_bobot = 0;
                        while($row = mysqli_fetch_assoc($result)): 
                            $total_bobot += $row['bobot'];
                        ?>
                        <tr>
                            <td><?= $row['kode_kriteria'] ?></td>
                            <td><?= $row['nama_kriteria'] ?></td>
                            <td>
                                <?php if($row['jenis_kriteria'] == 'benefit'): ?>
                                    <span class="badge badge-success">Benefit</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Cost</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="bobot[<?= $row['id'] ?>]" class="form-control" value="<?= $row['bobot'] ?>" required style="width: 150px;">
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <tr>
                            <th colspan="3" class="text-right">Total Bobot:</th>
                            <th>
                                <span class="<?= abs($total_bobot - 1) > 0.001 ? 'text-danger' : 'text-success' ?> font-weight-bold">
                                    <?= number_format($total_bobot, 2) ?>
                                </span>
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save"></i> Simpan Perubahan Bobot</button>
        </form>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
