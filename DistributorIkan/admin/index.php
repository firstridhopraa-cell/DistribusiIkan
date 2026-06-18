<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

// Total Pelanggan
$q_pelanggan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan");
$tot_pelanggan = mysqli_fetch_assoc($q_pelanggan)['total'];

// Total Jenis Ikan
$q_ikan = mysqli_query($conn, "SELECT COUNT(*) as total FROM jenis_ikan");
$tot_ikan = mysqli_fetch_assoc($q_ikan)['total'];

// Total Pesanan
$q_pesanan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan");
$tot_pesanan = mysqli_fetch_assoc($q_pesanan)['total'];

// Total Stok Ikan
$q_stok = mysqli_query($conn, "SELECT SUM(stok) as total FROM jenis_ikan");
$tot_stok = mysqli_fetch_assoc($q_stok)['total'] ?? 0;

// Total Transaksi
$q_transaksi = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM pesanan");
$tot_transaksi = mysqli_fetch_assoc($q_transaksi)['total'] ?? 0;

// Ranking tertinggi Distribusi
$q_rank_dist = mysqli_query($conn, "SELECT p.nama_pelanggan, h.nilai_akhir FROM hasil_distribusi h JOIN pesanan ps ON h.id_pesanan = ps.id JOIN pelanggan p ON ps.id_pelanggan = p.id ORDER BY h.ranking ASC LIMIT 1");
$rank_dist = mysqli_fetch_assoc($q_rank_dist);

// Ranking tertinggi Stok
$q_rank_stok = mysqli_query($conn, "SELECT j.nama_ikan, h.nilai_akhir FROM hasil_stok h JOIN jenis_ikan j ON h.id_jenis_ikan = j.id ORDER BY h.ranking ASC LIMIT 1");
$rank_stok = mysqli_fetch_assoc($q_rank_stok);

// Ranking tertinggi Pelanggan
$q_rank_pelanggan = mysqli_query($conn, "SELECT p.nama_pelanggan, h.nilai_akhir FROM hasil_pelanggan h JOIN pelanggan p ON h.id_pelanggan = p.id ORDER BY h.ranking ASC LIMIT 1");
$rank_pelanggan = mysqli_fetch_assoc($q_rank_pelanggan);

require_once '../includes/header.php';
?>

<div class="dashboard-cards">
    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Total Pelanggan</h3>
            <div class="value"><?= $tot_pelanggan ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-users"></i></div>
    </div>
    
    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Total Ikan</h3>
            <div class="value"><?= $tot_ikan ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-fish"></i></div>
    </div>
    
    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Total Pesanan</h3>
            <div class="value"><?= $tot_pesanan ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-shopping-cart"></i></div>
    </div>

    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Total Stok (Kg)</h3>
            <div class="value"><?= number_format($tot_stok, 2, ',', '.') ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-boxes"></i></div>
    </div>
    
    <div class="card-stat" style="grid-column: span 2;">
        <div class="card-stat-info">
            <h3>Total Transaksi</h3>
            <div class="value">Rp <?= number_format($tot_transaksi, 0, ',', '.') ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-money-bill-wave"></i></div>
    </div>
</div>

<div class="dashboard-cards">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-trophy"></i> Top Prioritas Distribusi</h3>
        </div>
        <div class="card-body text-center">
            <?php if($rank_dist): ?>
                <h2><?= $rank_dist['nama_pelanggan'] ?></h2>
                <p class="text-muted">Nilai: <?= number_format($rank_dist['nilai_akhir'], 4) ?></p>
                <a href="hasil_distribusi.php" class="btn btn-primary btn-sm mt-3">Lihat Detail</a>
            <?php else: ?>
                <p class="text-muted">Belum ada data perhitungan.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-trophy"></i> Top Prioritas Stok</h3>
        </div>
        <div class="card-body text-center">
            <?php if($rank_stok): ?>
                <h2><?= $rank_stok['nama_ikan'] ?></h2>
                <p class="text-muted">Nilai: <?= number_format($rank_stok['nilai_akhir'], 4) ?></p>
                <a href="hasil_stok.php" class="btn btn-warning btn-sm mt-3">Lihat Detail</a>
            <?php else: ?>
                <p class="text-muted">Belum ada data perhitungan.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-trophy"></i> Top Prioritas Pelanggan</h3>
        </div>
        <div class="card-body text-center">
            <?php if($rank_pelanggan): ?>
                <h2><?= $rank_pelanggan['nama_pelanggan'] ?></h2>
                <p class="text-muted">Nilai: <?= number_format($rank_pelanggan['nilai_akhir'], 4) ?></p>
                <a href="hasil_pelanggan.php" class="btn btn-success btn-sm mt-3">Lihat Detail</a>
            <?php else: ?>
                <p class="text-muted">Belum ada data perhitungan.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
