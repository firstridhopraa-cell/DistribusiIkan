<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT h.*, p.nama_pelanggan, p.status_pelanggan,
          COALESCE((SELECT SUM(total_harga) FROM pesanan WHERE id_pelanggan = p.id), 0) as total_transaksi,
          COALESCE((SELECT COUNT(*) FROM pesanan WHERE id_pelanggan = p.id), 0) as frekuensi
          FROM hasil_pelanggan h 
          JOIN pelanggan p ON h.id_pelanggan = p.id 
          ORDER BY h.ranking ASC";
$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ranking Prioritas Pelanggan</h3>
        <a href="cetak_pelanggan.php" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Cetak Laporan</a>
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
                        <th>Nama Pelanggan</th>
                        <th>Status</th>
                        <th>Total Transaksi</th>
                        <th>Frekuensi Pembelian</th>
                        <th>Skor Prioritas (V)</th>
                        <th>Rekomendasi</th>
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
                                    <a href="proses_hitung_all.php" class="btn btn-warning"><i class="fas fa-sync-alt"></i> Hitung Prioritas Pelanggan</a>
                                <?php else: ?>
                                    <a href="hitung_pelanggan.php" class="btn btn-primary"><i class="fas fa-calculator"></i> Lanjut ke Hitung SAW</a>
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
                        <td><strong><?= $row['nama_pelanggan'] ?></strong></td>
                        <td>
                            <?php 
                                $b_stat = 'secondary';
                                if($row['status_pelanggan'] == 'Utama') $b_stat = 'primary';
                                else if($row['status_pelanggan'] == 'Tetap') $b_stat = 'success';
                            ?>
                            <span class="badge badge-<?= $b_stat ?>"><?= $row['status_pelanggan'] ?></span>
                        </td>
                        </td>
                        <td>Rp <?= number_format($row['total_transaksi'], 0, ',', '.') ?></td>
                        <td><?= $row['frekuensi'] ?>x Transaksi</td>
                        <td><strong><?= number_format($row['nilai_akhir'], 4) ?></strong></td>
                        <td>
                            <?php 
                            if($row['ranking'] <= 3) {
                                echo '<span class="badge badge-success"><i class="fas fa-crown"></i> Pelanggan Prioritas</span>';
                            } elseif($row['ranking'] <= 6) {
                                echo '<span class="badge badge-info"><i class="fas fa-star"></i> Pelanggan Potensial</span>';
                            } else {
                                echo '<span class="badge badge-secondary"><i class="fas fa-user"></i> Pelanggan Reguler</span>';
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
