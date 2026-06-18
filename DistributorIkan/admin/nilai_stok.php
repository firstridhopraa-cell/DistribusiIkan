<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_pemilik.php");
    exit();
}
if (isset($_GET['generate']) && $_GET['generate'] == '1') {
    $q_ikan = mysqli_query($conn, "SELECT * FROM jenis_ikan");
    
    // Clear old values
    mysqli_query($conn, "DELETE FROM nilai_stok");

    while ($row = mysqli_fetch_assoc($q_ikan)) {
        $id_ikan = $row['id'];
        
        // C1: Stok (Cost) -> $row['stok']
        $c1 = $row['stok'];
        
        // C2: Tingkat Permintaan (Benefit) -> Total jumlah_pesanan
        $q_permintaan = mysqli_query($conn, "SELECT SUM(jumlah_pesanan) as tot FROM pesanan WHERE id_jenis_ikan='$id_ikan'");
        $tot_permintaan = mysqli_fetch_assoc($q_permintaan)['tot'] ?? 0;
        $c2 = $tot_permintaan;
        
        // C3: Harga Beli (Cost) -> $row['harga_beli']
        $c3 = $row['harga_beli'];
        
        // C4: Harga Jual Default (Benefit) -> $row['harga_jual_default']
        $c4 = $row['harga_jual_default'];
        
        // C5: Keuntungan (Benefit) -> Harga Jual - Harga Beli
        $c5 = $row['harga_jual_default'] - $row['harga_beli'];
        
        // C6: Daya Tahan Ikan (Benefit) -> $row['daya_tahan']
        $c6 = $row['daya_tahan'];
        
        // Insert ke tabel nilai_stok
        $kriteria = ['C1'=>$c1, 'C2'=>$c2, 'C3'=>$c3, 'C4'=>$c4, 'C5'=>$c5, 'C6'=>$c6];
        
        foreach ($kriteria as $kode => $nilai) {
            $q_k = mysqli_query($conn, "SELECT id FROM kriteria_stok WHERE kode_kriteria='$kode'");
            if (mysqli_num_rows($q_k) > 0) {
                $id_k = mysqli_fetch_assoc($q_k)['id'];
                mysqli_query($conn, "INSERT INTO nilai_stok (id_jenis_ikan, id_kriteria, nilai) VALUES ('$id_ikan', '$id_k', '$nilai')");
            }
        }
    }
    $_SESSION['success'] = "Nilai alternatif berhasil digenerate secara otomatis dari data Ikan dan Pesanan.";
    header("Location: nilai_stok.php");
    exit();
}

// Ambil matriks nilai (Pivot)
$q_val = mysqli_query($conn, "SELECT DISTINCT ns.id_jenis_ikan, j.nama_ikan 
                              FROM nilai_stok ns 
                              JOIN jenis_ikan j ON ns.id_jenis_ikan = j.id");

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Nilai Alternatif Pengadaan Stok</h3>
    </div>
    <div class="card-body">
        
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Nilai alternatif dihitung otomatis berdasarkan data stok, harga, dan akumulasi tingkat permintaan dari data pesanan. Klik tombol Generate di bawah untuk memperbarui data matriks.
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <a href="?generate=1" class="btn btn-primary mb-3"><i class="fas fa-sync"></i> Generate Nilai Stok</a>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Alternatif (Jenis Ikan)</th>
                        <th>C1 (Stok Tersisa)</th>
                        <th>C2 (Permintaan)</th>
                        <th>C3 (Harga Beli)</th>
                        <th>C4 (Harga Jual)</th>
                        <th>C5 (Keuntungan)</th>
                        <th>C6 (Daya Tahan)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($q_val) == 0): ?>
                        <tr><td colspan="7" class="text-center">Data matriks kosong. Silakan generate nilai terlebih dahulu.</td></tr>
                    <?php 
                    else:
                        while($row = mysqli_fetch_assoc($q_val)): 
                            $id_ikan = $row['id_jenis_ikan'];
                            
                            $vals = [];
                            for($i=1; $i<=6; $i++){
                                $q_v = mysqli_query($conn, "SELECT nilai FROM nilai_stok ns JOIN kriteria_stok ks ON ns.id_kriteria=ks.id WHERE ns.id_jenis_ikan='$id_ikan' AND ks.kode_kriteria='C$i'");
                                if(mysqli_num_rows($q_v) > 0) {
                                    $vals["C$i"] = mysqli_fetch_assoc($q_v)['nilai'];
                                } else {
                                    $vals["C$i"] = 0;
                                }
                            }
                    ?>
                    <tr>
                        <td><strong><?= $row['nama_ikan'] ?></strong></td>
                        <td><?= number_format($vals['C1'], 2) ?> Kg</td>
                        <td><?= number_format($vals['C2'], 2) ?> Kg</td>
                        <td>Rp <?= number_format($vals['C3'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($vals['C4'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($vals['C5'], 0, ',', '.') ?></td>
                        <td><?= number_format($vals['C6'], 0) ?> Hari</td>
                    </tr>
                    <?php 
                        endwhile; 
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
        
        <?php if(mysqli_num_rows($q_val) > 0): ?>
            <a href="hitung_stok.php" class="btn btn-success mt-3"><i class="fas fa-calculator"></i> Lanjut Hitung SAW</a>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
