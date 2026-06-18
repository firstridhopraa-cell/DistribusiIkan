<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_pemilik.php");
    exit();
}
if (isset($_GET['generate']) && $_GET['generate'] == '1') {
    // 1. Ambil pesanan yang perlu diprioritaskan (Pending/Diproses)
    $q_pesanan = mysqli_query($conn, "SELECT ps.*, p.prioritas_pelanggan, p.jarak, j.stok 
                                      FROM pesanan ps 
                                      JOIN pelanggan p ON ps.id_pelanggan = p.id 
                                      JOIN jenis_ikan j ON ps.id_jenis_ikan = j.id 
                                      WHERE ps.status_pesanan IN ('Pending', 'Diproses')");
    
    // Clear old values for valid orders
    mysqli_query($conn, "DELETE FROM nilai_distribusi");

    while ($row = mysqli_fetch_assoc($q_pesanan)) {
        $id_pesanan = $row['id'];
        
        // Hitung Kriteria
        // C1: Jumlah Pesanan (Benefit) -> $row['jumlah_pesanan']
        $c1 = $row['jumlah_pesanan'];
        
        // C2: Jarak (Cost) -> $row['jarak']
        $c2 = $row['jarak'];
        
        // C3: Prioritas Pelanggan (Benefit) -> $row['prioritas_pelanggan']
        $c3 = $row['prioritas_pelanggan'];
        
        // C4: Waktu Pemesanan / Lama Menunggu dalam jam (Benefit) -> (now - tanggal_pesanan)
        $tgl_pesan = strtotime($row['tanggal_pesanan']);
        $now = time();
        $lama_menunggu_jam = max(1, round(abs($now - $tgl_pesan) / 3600)); // Minimal 1 jam agar tidak 0
        $c4 = $lama_menunggu_jam;
        
        // C5: Ketersediaan Stok (Benefit)
        $stok = $row['stok'];
        $jml = $row['jumlah_pesanan'];
        if ($stok >= $jml) {
            $c5 = 100;
        } elseif ($stok > 0) {
            $c5 = 50;
        } else {
            $c5 = 0;
        }
        
        // C6: Nilai Transaksi (Benefit) -> $row['total_harga']
        $c6 = $row['total_harga'];
        
        // Insert ke tabel nilai_distribusi
        $kriteria = ['C1'=>$c1, 'C2'=>$c2, 'C3'=>$c3, 'C4'=>$c4, 'C5'=>$c5, 'C6'=>$c6];
        
        foreach ($kriteria as $kode => $nilai) {
            // Ambil id_kriteria
            $q_k = mysqli_query($conn, "SELECT id FROM kriteria_distribusi WHERE kode_kriteria='$kode'");
            if (mysqli_num_rows($q_k) > 0) {
                $id_k = mysqli_fetch_assoc($q_k)['id'];
                mysqli_query($conn, "INSERT INTO nilai_distribusi (id_pesanan, id_kriteria, nilai) VALUES ('$id_pesanan', '$id_k', '$nilai')");
            }
        }
    }
    $_SESSION['success'] = "Nilai alternatif berhasil digenerate secara otomatis dari data pesanan.";
    header("Location: nilai_distribusi.php");
    exit();
}

// Ambil matriks nilai (Pivot)
$q_pesanan_val = mysqli_query($conn, "SELECT DISTINCT nd.id_pesanan, p.nama_pelanggan, j.nama_ikan 
                                      FROM nilai_distribusi nd 
                                      JOIN pesanan ps ON nd.id_pesanan = ps.id 
                                      JOIN pelanggan p ON ps.id_pelanggan = p.id 
                                      JOIN jenis_ikan j ON ps.id_jenis_ikan = j.id");

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Nilai Alternatif Distribusi</h3>
    </div>
    <div class="card-body">
        
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Nilai alternatif (C1-C6) dihitung secara otomatis berdasarkan data pesanan yang berstatus <strong>Pending</strong> atau <strong>Diproses</strong>. Klik tombol Generate di bawah untuk memperbarui data matriks.
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <a href="?generate=1" class="btn btn-primary mb-3"><i class="fas fa-sync"></i> Generate Nilai dari Data Pesanan</a>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Alternatif (Pesanan)</th>
                        <th>C1 (Jml Pesanan)</th>
                        <th>C2 (Jarak)</th>
                        <th>C3 (Prioritas)</th>
                        <th>C4 (Waktu Tunggu)</th>
                        <th>C5 (Stok)</th>
                        <th>C6 (Total Transaksi)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($q_pesanan_val) == 0): ?>
                        <tr><td colspan="7" class="text-center">Data matriks kosong. Silakan generate nilai terlebih dahulu.</td></tr>
                    <?php 
                    else:
                        while($row = mysqli_fetch_assoc($q_pesanan_val)): 
                            $id_p = $row['id_pesanan'];
                            
                            // Get values per criteria
                            $vals = [];
                            for($i=1; $i<=6; $i++){
                                $q_v = mysqli_query($conn, "SELECT nilai FROM nilai_distribusi nd JOIN kriteria_distribusi kd ON nd.id_kriteria=kd.id WHERE nd.id_pesanan='$id_p' AND kd.kode_kriteria='C$i'");
                                if(mysqli_num_rows($q_v) > 0) {
                                    $vals["C$i"] = mysqli_fetch_assoc($q_v)['nilai'];
                                } else {
                                    $vals["C$i"] = 0;
                                }
                            }
                    ?>
                    <tr>
                        <td><strong><?= $row['nama_pelanggan'] ?></strong><br><small><?= $row['nama_ikan'] ?></small></td>
                        <td><?= number_format($vals['C1'], 2) ?></td>
                        <td><?= number_format($vals['C2'], 2) ?></td>
                        <td><?= number_format($vals['C3'], 2) ?></td>
                        <td><?= number_format($vals['C4'], 2) ?></td>
                        <td><?= number_format($vals['C5'], 2) ?></td>
                        <td>Rp <?= number_format($vals['C6'], 0, ',', '.') ?></td>
                    </tr>
                    <?php 
                        endwhile; 
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
        
        <?php if(mysqli_num_rows($q_pesanan_val) > 0): ?>
            <a href="hitung_distribusi.php" class="btn btn-success mt-3"><i class="fas fa-calculator"></i> Lanjut Hitung SAW</a>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
