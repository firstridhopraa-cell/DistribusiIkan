<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT h.*, p.nama_pelanggan, j.nama_ikan, ps.tanggal_pesanan, ps.jumlah_pesanan, ps.status_pesanan, ps.total_harga 
          FROM hasil_distribusi h 
          JOIN pesanan ps ON h.id_pesanan = ps.id 
          JOIN pelanggan p ON ps.id_pelanggan = p.id 
          JOIN jenis_ikan j ON ps.id_jenis_ikan = j.id 
          ORDER BY h.ranking ASC";
$result = mysqli_query($conn, $query);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ranking Prioritas Distribusi</h3>
        <a href="cetak_distribusi.php" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Cetak Laporan</a>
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
                        <th>Pelanggan</th>
                        <th>Pesanan</th>
                        <th>Tanggal Pesanan</th>
                        <th>Total Belanja</th>
                        <th>Skor Prioritas (V)</th>
                        <?php if($_SESSION['role'] == 'pemilik'): ?>
                        <th>Rekomendasi</th>
                        <?php else: ?>
                        <th>Status</th>
                        <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="<?= $_SESSION['role'] == 'pemilik' ? '7' : '7' ?>" class="text-center" style="padding: 3rem 1rem;">
                                <i class="fas fa-inbox text-muted" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <h5>Data prioritas belum dihitung</h5>
                                <p class="text-muted">Klik tombol di bawah untuk memperbarui hasil prioritas.</p>
                                <?php if($_SESSION['role'] == 'pemilik'): ?>
                                    <a href="proses_hitung_all.php" class="btn btn-warning"><i class="fas fa-sync-alt"></i> Hitung Prioritas Distribusi</a>
                                <?php else: ?>
                                    <a href="hitung_distribusi.php" class="btn btn-primary"><i class="fas fa-calculator"></i> Lanjut ke Hitung SAW</a>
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
                        <td><?= $row['jumlah_pesanan'] ?> Kg <?= $row['nama_ikan'] ?></td>
                        <td><?= date('d M Y H:i', strtotime($row['tanggal_pesanan'])) ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td><strong><?= number_format($row['nilai_akhir'], 4) ?></strong></td>
                        
                        <?php if($_SESSION['role'] == 'pemilik'): 
                            $rek = "";
                            $rek_class = "";
                            if($row['ranking'] <= 3) {
                                $rek = "Segera Kirim"; $rek_class = "success";
                            } elseif($row['ranking'] <= 6) {
                                $rek = "Kirim Setelah Prioritas Utama"; $rek_class = "warning";
                            } else {
                                $rek = "Prioritas Normal"; $rek_class = "secondary";
                            }
                        ?>
                        <td><span class="badge badge-<?= $rek_class ?>"><?= $rek ?></span></td>
                        <?php else: ?>
                        <td>
                            <span class="badge badge-<?= $row['status_pesanan']=='Pending'?'warning':'primary' ?>"><?= $row['status_pesanan'] ?></span>
                        </td>
                        <td>
                            <?php if($row['status_pesanan'] == 'Pending' || $row['status_pesanan'] == 'Diproses'): ?>
                                <a href="kelola_pesanan.php?edit=<?= $row['id_pesanan'] ?>" class="btn btn-sm btn-info" title="Update Status Pesanan"><i class="fas fa-check"></i> Proses</a>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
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
