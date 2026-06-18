<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT h.*, j.nama_ikan, j.stok,
          COALESCE((SELECT SUM(jumlah_pesanan) FROM pesanan WHERE id_jenis_ikan = j.id), 0) as tingkat_permintaan,
          COALESCE((SELECT SUM(total_harga) FROM pesanan WHERE id_jenis_ikan = j.id), 0) as total_nilai_permintaan
          FROM hasil_stok h 
          JOIN jenis_ikan j ON h.id_jenis_ikan = j.id 
          ORDER BY h.ranking ASC";
$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ranking Prioritas Stok</h3>
        <a href="cetak_stok.php" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Cetak Laporan</a>
    </div>
    <div class="card-body">
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Jenis Ikan</th>
                        <th>Stok Saat Ini</th>
                        <th>Tingkat Permintaan</th>
                        <th>Total Nilai Permintaan</th>
                        <th>Skor Prioritas (V)</th>
                        <th>Rekomendasi Restock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 3rem 1rem;">
                                <i class="fas fa-inbox text-muted" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <h5>Data prioritas belum dihitung</h5>
                                <p class="text-muted">Klik tombol di bawah untuk memperbarui hasil prioritas.</p>
                                <?php if($_SESSION['role'] == 'pemilik'): ?>
                                    <a href="proses_hitung_all.php" class="btn btn-warning"><i class="fas fa-sync-alt"></i> Hitung Prioritas Stok</a>
                                <?php else: ?>
                                    <a href="hitung_stok.php" class="btn btn-primary"><i class="fas fa-calculator"></i> Lanjut ke Hitung SAW</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php 
                    else:
                        while($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td>
                            <?php if($row['ranking'] == 1): ?>
                                <span class="badge badge-warning" style="font-size: 1rem;"><i class="fas fa-trophy"></i> 1</span>
                            <?php elseif($row['ranking'] <= 3): ?>
                                <span class="badge badge-success" style="font-size: 0.9rem;"><?= $row['ranking'] ?></span>
                            <?php else: ?>
                                <span class="badge badge-secondary"><?= $row['ranking'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= $row['nama_ikan'] ?></strong></td>
                        <td><?= number_format($row['stok'], 2) ?> Kg</td>
                        <td><?= number_format($row['tingkat_permintaan'], 2) ?> Kg</td>
                        <td>Rp <?= number_format($row['total_nilai_permintaan'], 0, ',', '.') ?></td>
                        <td><strong><?= number_format($row['nilai_akhir'], 4) ?></strong></td>
                        <td>
                            <?php 
                            if($row['ranking'] <= 3) {
                                echo '<span class="badge badge-danger"><i class="fas fa-exclamation-circle"></i> Restock Segera</span>';
                            } elseif($row['ranking'] <= 6) {
                                echo '<span class="badge badge-warning"><i class="fas fa-eye"></i> Pantau Stok</span>';
                            } else {
                                echo '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Stok Masih Aman</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    endif;
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
