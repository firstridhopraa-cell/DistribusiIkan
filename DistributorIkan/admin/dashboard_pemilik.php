<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] != 'pemilik') {
    header("Location: index.php");
    exit;
}

// 1. Total Pelanggan
$q_pelanggan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan");
$tot_pelanggan = mysqli_fetch_assoc($q_pelanggan)['total'];

// 2. Total Jenis Ikan
$q_ikan = mysqli_query($conn, "SELECT COUNT(*) as total FROM jenis_ikan");
$tot_ikan = mysqli_fetch_assoc($q_ikan)['total'];

// 3. Total Pesanan Pending
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE status_pesanan='Pending'");
$tot_pending = mysqli_fetch_assoc($q_pending)['total'];

// 4. Total Stok Ikan
$q_stok = mysqli_query($conn, "SELECT SUM(stok) as total FROM jenis_ikan");
$tot_stok = mysqli_fetch_assoc($q_stok)['total'] ?? 0;

// 5. Total Transaksi (Selesai/Semua?) Asumsi semua
$q_transaksi = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM pesanan");
$tot_transaksi = mysqli_fetch_assoc($q_transaksi)['total'] ?? 0;

// 6. Pesanan Terbaru (Hari ini)
$q_pesanan_baru = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal_pesanan) = CURDATE()");
$tot_pesanan_baru = mysqli_fetch_assoc($q_pesanan_baru)['total'];

// 7. Stok Ikan Menipis (Stok < 20)
$q_stok_menipis = mysqli_query($conn, "SELECT COUNT(*) as total FROM jenis_ikan WHERE stok < 20");
$tot_stok_menipis = mysqli_fetch_assoc($q_stok_menipis)['total'];

// 8. Ranking tertinggi Distribusi
$q_rank_dist = mysqli_query($conn, "SELECT p.nama_pelanggan, h.nilai_akhir FROM hasil_distribusi h JOIN pesanan ps ON h.id_pesanan = ps.id JOIN pelanggan p ON ps.id_pelanggan = p.id ORDER BY h.ranking ASC LIMIT 1");
$rank_dist = mysqli_fetch_assoc($q_rank_dist);

// 9. Ranking tertinggi Stok
$q_rank_stok = mysqli_query($conn, "SELECT j.nama_ikan, h.nilai_akhir FROM hasil_stok h JOIN jenis_ikan j ON h.id_jenis_ikan = j.id ORDER BY h.ranking ASC LIMIT 1");
$rank_stok = mysqli_fetch_assoc($q_rank_stok);

// 10. Ranking tertinggi Pelanggan
$q_rank_pelanggan = mysqli_query($conn, "SELECT p.nama_pelanggan, h.nilai_akhir FROM hasil_pelanggan h JOIN pelanggan p ON h.id_pelanggan = p.id ORDER BY h.ranking ASC LIMIT 1");
$rank_pelanggan = mysqli_fetch_assoc($q_rank_pelanggan);

require_once '../includes/header.php';
?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="card mb-4" style="background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); color: white; border: none; box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="color: white; margin-bottom: 0.5rem;"><i class="fas fa-hand-sparkles"></i> Selamat Datang, <?= $_SESSION['nama'] ?>!</h2>
                <p style="margin-bottom: 0; opacity: 0.9;">Berikut adalah ringkasan data operasional distribusi ikan Anda hari ini.</p>
            </div>
            <div>
                <a href="proses_hitung_all.php" class="btn btn-warning btn-lg" style="font-weight: 700; color: #fff; box-shadow: 0 4px 15px rgba(243, 114, 44, 0.4);"><i class="fas fa-sync-alt"></i> Perbarui Semua Prioritas</a>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h4 style="margin-bottom: 1.5rem;"><i class="fas fa-bolt text-primary"></i> Akses Cepat Menu Utama</h4>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="kelola_pesanan.php" class="btn btn-outline-primary" style="flex: 1; min-width: 150px; font-weight: 600;"><i class="fas fa-shopping-cart mb-2" style="font-size: 1.5rem; display: block;"></i> Data Pesanan</a>
            <a href="kelola_pelanggan.php" class="btn btn-outline-primary" style="flex: 1; min-width: 150px; font-weight: 600;"><i class="fas fa-users mb-2" style="font-size: 1.5rem; display: block;"></i> Data Pelanggan</a>
            <a href="kelola_ikan.php" class="btn btn-outline-primary" style="flex: 1; min-width: 150px; font-weight: 600;"><i class="fas fa-fish mb-2" style="font-size: 1.5rem; display: block;"></i> Stok Ikan</a>
            <a href="kelola_harga_pelanggan.php" class="btn btn-outline-primary" style="flex: 1; min-width: 150px; font-weight: 600;"><i class="fas fa-tags mb-2" style="font-size: 1.5rem; display: block;"></i> Harga Khusus</a>
        </div>
    </div>
</div>

<h4 class="mb-3">Ringkasan Operasional</h4>
<div class="dashboard-cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Pesanan Pending</h3>
            <div class="value text-warning"><?= $tot_pending ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-clock"></i></div>
    </div>
    
    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Pesanan Hari Ini</h3>
            <div class="value text-success"><?= $tot_pesanan_baru ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-cart-arrow-down"></i></div>
    </div>

    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Stok Menipis</h3>
            <div class="value text-danger"><?= $tot_stok_menipis ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
    </div>

    <div class="card-stat">
        <div class="card-stat-info">
            <h3>Total Pelanggan</h3>
            <div class="value text-primary"><?= $tot_pelanggan ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-users"></i></div>
    </div>
    
    <div class="card-stat" style="grid-column: span 2;">
        <div class="card-stat-info">
            <h3>Total Transaksi</h3>
            <div class="value">Rp <?= number_format($tot_transaksi, 0, ',', '.') ?></div>
        </div>
        <div class="card-stat-icon"><i class="fas fa-money-bill-wave"></i></div>
    </div>
</div>

<h4 class="mb-3 mt-2">Hasil Rekomendasi Teratas</h4>
<div class="dashboard-cards">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-truck text-primary"></i> Prioritas Distribusi</h3>
        </div>
        <div class="card-body text-center">
            <?php if($rank_dist): ?>
                <h2><?= $rank_dist['nama_pelanggan'] ?></h2>
                <p class="text-muted">Rekomendasi: <strong>Segera Kirim</strong></p>
                <a href="hasil_distribusi.php" class="btn btn-primary btn-sm mt-2">Lihat Laporan Distribusi</a>
            <?php else: ?>
                <p class="text-muted mb-3">Belum ada perhitungan.</p>
                <a href="proses_hitung_all.php" class="btn btn-outline-primary btn-sm">Perbarui Prioritas</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-boxes text-warning"></i> Prioritas Stok</h3>
        </div>
        <div class="card-body text-center">
            <?php if($rank_stok): ?>
                <h2><?= $rank_stok['nama_ikan'] ?></h2>
                <p class="text-muted">Rekomendasi: <strong>Restock Segera</strong></p>
                <a href="hasil_stok.php" class="btn btn-warning btn-sm mt-2">Lihat Laporan Stok</a>
            <?php else: ?>
                <p class="text-muted mb-3">Belum ada perhitungan.</p>
                <a href="proses_hitung_all.php" class="btn btn-outline-warning btn-sm">Perbarui Prioritas</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-star text-success"></i> Prioritas Pelanggan</h3>
        </div>
        <div class="card-body text-center">
            <?php if($rank_pelanggan): ?>
                <h2><?= $rank_pelanggan['nama_pelanggan'] ?></h2>
                <p class="text-muted">Rekomendasi: <strong>Pelanggan Prioritas</strong></p>
                <a href="hasil_pelanggan.php" class="btn btn-success btn-sm mt-2">Lihat Laporan Pelanggan</a>
            <?php else: ?>
                <p class="text-muted mb-3">Belum ada perhitungan.</p>
                <a href="proses_hitung_all.php" class="btn btn-outline-success btn-sm">Perbarui Prioritas</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
