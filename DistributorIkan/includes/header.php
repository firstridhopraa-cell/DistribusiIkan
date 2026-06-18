<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem SAW Distribusi Ikan</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="wrapper">
        <div class="sidebar-overlay" id="sidebar-overlay"></div>
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-fish"></i> SPK Ikan</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="<?= $_SESSION['role'] == 'pemilik' ? 'dashboard_pemilik.php' : 'index.php' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="menu-header">Master Data</li>
                <li><a href="kelola_pelanggan.php"><i class="fas fa-users"></i> Data Pelanggan</a></li>
                <li><a href="kelola_ikan.php"><i class="fas fa-fish"></i> Data Jenis Ikan</a></li>
                <li><a href="kelola_harga_pelanggan.php"><i class="fas fa-tags"></i> Harga Khusus</a></li>
                <li><a href="kelola_pesanan.php"><i class="fas fa-shopping-cart"></i> Data Pesanan</a></li>
                
                <?php if($_SESSION['role'] == 'admin'): ?>
                <li class="menu-header">PRIORITAS DISTRIBUSI PESANAN</li>
                <li><a href="kriteria_distribusi.php"><i class="fas fa-list"></i> Kriteria Distribusi</a></li>
                <li><a href="nilai_distribusi.php"><i class="fas fa-star"></i> Nilai Distribusi</a></li>
                <li><a href="hitung_distribusi.php"><i class="fas fa-calculator"></i> Hitung Distribusi</a></li>
                <li><a href="hasil_distribusi.php"><i class="fas fa-trophy"></i> Hasil Distribusi</a></li>
                
                <li class="menu-header">PRIORITAS PENGADAAN STOK</li>
                <li><a href="kriteria_stok.php"><i class="fas fa-list"></i> Kriteria Stok</a></li>
                <li><a href="nilai_stok.php"><i class="fas fa-star"></i> Nilai Stok</a></li>
                <li><a href="hitung_stok.php"><i class="fas fa-calculator"></i> Hitung Stok</a></li>
                <li><a href="hasil_stok.php"><i class="fas fa-trophy"></i> Hasil Stok</a></li>
                
                <li class="menu-header">PRIORITAS PELANGGAN</li>
                <li><a href="kriteria_pelanggan.php"><i class="fas fa-list"></i> Kriteria Pelanggan</a></li>
                <li><a href="nilai_pelanggan.php"><i class="fas fa-star"></i> Nilai Pelanggan</a></li>
                <li><a href="hitung_pelanggan.php"><i class="fas fa-calculator"></i> Hitung Pelanggan</a></li>
                <li><a href="hasil_pelanggan.php"><i class="fas fa-trophy"></i> Hasil Pelanggan</a></li>
                <?php else: ?>
                <li class="menu-header">LAPORAN & HASIL SPK</li>
                <li><a href="hasil_distribusi.php"><i class="fas fa-truck"></i> Prioritas Distribusi</a></li>
                <li><a href="hasil_stok.php"><i class="fas fa-boxes"></i> Prioritas Stok</a></li>
                <li><a href="hasil_pelanggan.php"><i class="fas fa-star"></i> Prioritas Pelanggan</a></li>
                <?php endif; ?>
                
                <li class="menu-header">Sistem</li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <button id="sidebar-toggle"><i class="fas fa-bars"></i></button>
                    <h2 class="page-title"><?= $_SESSION['role'] == 'pemilik' ? 'Dashboard Pemilik' : 'Dashboard Admin' ?></h2>
                </div>
                <div class="topbar-right">
                    <span class="user-name"><i class="fas fa-user-circle"></i> <?= $_SESSION['nama'] ?? 'Admin' ?></span>
                </div>
            </header>
            <div class="content">
