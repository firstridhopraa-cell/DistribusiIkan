<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_pemilik.php");
    exit();
}
if (isset($_GET['generate']) && $_GET['generate'] == '1') {
    $q_pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
    
    // Clear old values
    mysqli_query($conn, "DELETE FROM nilai_pelanggan");

    while ($row = mysqli_fetch_assoc($q_pelanggan)) {
        $id_pelanggan = $row['id'];
        
        // C1: Total Transaksi (Benefit)
        $q_trans = mysqli_query($conn, "SELECT SUM(total_harga) as tot FROM pesanan WHERE id_pelanggan='$id_pelanggan' AND status_pesanan='Selesai'");
        $c1 = mysqli_fetch_assoc($q_trans)['tot'] ?? 0;
        
        // C2: Frekuensi Pesanan (Benefit)
        $q_freq = mysqli_query($conn, "SELECT COUNT(*) as tot FROM pesanan WHERE id_pelanggan='$id_pelanggan'");
        $c2 = mysqli_fetch_assoc($q_freq)['tot'] ?? 0;
        
        // C3: Ketepatan Pembayaran (Benefit) -> Ratio of Tepat Waktu / Total Pesanan
        // Or simply count the number of Tepat Waktu orders. Using count is simpler.
        $q_tepat = mysqli_query($conn, "SELECT COUNT(*) as tot FROM pesanan WHERE id_pelanggan='$id_pelanggan' AND status_pembayaran='Tepat Waktu'");
        $c3 = mysqli_fetch_assoc($q_tepat)['tot'] ?? 0;
        
        // C4: Jarak Pengiriman (Cost)
        $c4 = $row['jarak'];
        
        // C5: Status Pelanggan (Benefit)
        if($row['status_pelanggan'] == 'Utama') $c5 = 100;
        elseif($row['status_pelanggan'] == 'Tetap') $c5 = 70;
        else $c5 = 40;
        
        // Insert ke tabel nilai_pelanggan
        $kriteria = ['C1'=>$c1, 'C2'=>$c2, 'C3'=>$c3, 'C4'=>$c4, 'C5'=>$c5];
        
        foreach ($kriteria as $kode => $nilai) {
            $q_k = mysqli_query($conn, "SELECT id FROM kriteria_pelanggan WHERE kode_kriteria='$kode'");
            if (mysqli_num_rows($q_k) > 0) {
                $id_k = mysqli_fetch_assoc($q_k)['id'];
                mysqli_query($conn, "INSERT INTO nilai_pelanggan (id_pelanggan, id_kriteria, nilai) VALUES ('$id_pelanggan', '$id_k', '$nilai')");
            }
        }
    }
    $_SESSION['success'] = "Nilai alternatif berhasil digenerate secara otomatis dari data Pelanggan dan Pesanan.";
    header("Location: nilai_pelanggan.php");
    exit();
}

// Ambil matriks nilai (Pivot)
$q_val = mysqli_query($conn, "SELECT DISTINCT np.id_pelanggan, p.nama_pelanggan, p.status_pelanggan 
                              FROM nilai_pelanggan np 
                              JOIN pelanggan p ON np.id_pelanggan = p.id");

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Nilai Alternatif Prioritas Pelanggan</h3>
    </div>
    <div class="card-body">
        
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Nilai alternatif dihitung otomatis berdasarkan history transaksi, frekuensi pesanan, ketepatan pembayaran, dan jarak pelanggan. Klik tombol Generate di bawah untuk memperbarui data matriks.
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <a href="?generate=1" class="btn btn-primary mb-3"><i class="fas fa-sync"></i> Generate Nilai Pelanggan</a>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Alternatif (Pelanggan)</th>
                        <th>C1 (Total Transaksi)</th>
                        <th>C2 (Frekuensi)</th>
                        <th>C3 (Ketepatan Bayar)</th>
                        <th>C4 (Jarak)</th>
                        <th>C5 (Status)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($q_val) == 0): ?>
                        <tr><td colspan="6" class="text-center">Data matriks kosong. Silakan generate nilai terlebih dahulu.</td></tr>
                    <?php 
                    else:
                        while($row = mysqli_fetch_assoc($q_val)): 
                            $id_p = $row['id_pelanggan'];
                            
                            $vals = [];
                            for($i=1; $i<=5; $i++){
                                $q_v = mysqli_query($conn, "SELECT nilai FROM nilai_pelanggan np JOIN kriteria_pelanggan kp ON np.id_kriteria=kp.id WHERE np.id_pelanggan='$id_p' AND kp.kode_kriteria='C$i'");
                                if(mysqli_num_rows($q_v) > 0) {
                                    $vals["C$i"] = mysqli_fetch_assoc($q_v)['nilai'];
                                } else {
                                    $vals["C$i"] = 0;
                                }
                            }
                    ?>
                    <tr>
                        <td><strong><?= $row['nama_pelanggan'] ?></strong><br><small><?= $row['status_pelanggan'] ?></small></td>
                        <td>Rp <?= number_format($vals['C1'], 0, ',', '.') ?></td>
                        <td><?= number_format($vals['C2'], 0) ?>x</td>
                        <td><?= number_format($vals['C3'], 0) ?>x Tepat</td>
                        <td><?= number_format($vals['C4'], 2) ?> Km</td>
                        <td><?= number_format($vals['C5'], 0) ?></td>
                    </tr>
                    <?php 
                        endwhile; 
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
        
        <?php if(mysqli_num_rows($q_val) > 0): ?>
            <a href="hitung_pelanggan.php" class="btn btn-success mt-3"><i class="fas fa-calculator"></i> Lanjut Hitung SAW</a>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
