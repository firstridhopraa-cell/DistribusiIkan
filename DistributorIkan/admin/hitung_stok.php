<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_pemilik.php");
    exit();
}
// Validasi Bobot
$q_bobot = mysqli_query($conn, "SELECT SUM(bobot) as total FROM kriteria_stok");
$tot_bobot = mysqli_fetch_assoc($q_bobot)['total'];

$is_valid_bobot = (abs($tot_bobot - 1) <= 0.001 || abs($tot_bobot - 100) <= 0.001);

if (isset($_GET['proses']) && $_GET['proses'] == '1' && $is_valid_bobot) {
    // 1. Ambil Nilai Min dan Max per Kriteria (Kolom)
    $kriteria = mysqli_query($conn, "SELECT * FROM kriteria_stok");
    $arr_kriteria = [];
    while($k = mysqli_fetch_assoc($kriteria)){
        $id_k = $k['id'];
        // Cari max/min dari tabel nilai_stok
        if($k['jenis_kriteria'] == 'benefit'){
            $q_max = mysqli_query($conn, "SELECT MAX(nilai) as m_val FROM nilai_stok WHERE id_kriteria='$id_k'");
            $arr_kriteria[$id_k]['ekstrem'] = mysqli_fetch_assoc($q_max)['m_val'];
        } else {
            $q_min = mysqli_query($conn, "SELECT MIN(nilai) as m_val FROM nilai_stok WHERE id_kriteria='$id_k'");
            $arr_kriteria[$id_k]['ekstrem'] = mysqli_fetch_assoc($q_min)['m_val'];
        }
        $arr_kriteria[$id_k]['jenis'] = $k['jenis_kriteria'];
        $arr_kriteria[$id_k]['bobot'] = $k['bobot'];
    }

    // 2. Clear hasil
    mysqli_query($conn, "DELETE FROM hasil_stok");

    // 3. Ambil Alternatif
    $alternatif = mysqli_query($conn, "SELECT DISTINCT id_jenis_ikan FROM nilai_stok");
    $hasil_akhir = [];
    
    while($a = mysqli_fetch_assoc($alternatif)){
        $id_ikan = $a['id_jenis_ikan'];
        $total_v = 0;
        
        $nilai = mysqli_query($conn, "SELECT id_kriteria, nilai FROM nilai_stok WHERE id_jenis_ikan='$id_ikan'");
        while($n = mysqli_fetch_assoc($nilai)){
            $id_k = $n['id_kriteria'];
            $x = $n['nilai'];
            $ekstrem = $arr_kriteria[$id_k]['ekstrem'];
            $jenis = $arr_kriteria[$id_k]['jenis'];
            $bobot = $arr_kriteria[$id_k]['bobot'];
            
            // Hitung Normalisasi
            if($jenis == 'benefit'){
                $r = ($ekstrem > 0) ? ($x / $ekstrem) : 0;
            } else {
                $r = ($x > 0) ? ($ekstrem / $x) : 0;
            }
            
            $v = $r * $bobot;
            $total_v += $v;
        }
        
        $hasil_akhir[] = [
            'id_jenis_ikan' => $id_ikan,
            'nilai_akhir' => $total_v
        ];
    }
    
    // Sort array by nilai_akhir DESC
    usort($hasil_akhir, function($a, $b) {
        return $b['nilai_akhir'] <=> $a['nilai_akhir'];
    });
    
    // 4. Save to hasil_stok with ranking
    $rank = 1;
    foreach($hasil_akhir as $h){
        $id_ikan = $h['id_jenis_ikan'];
        $na = $h['nilai_akhir'];
        mysqli_query($conn, "INSERT INTO hasil_stok (id_jenis_ikan, nilai_akhir, ranking) VALUES ('$id_ikan', '$na', '$rank')");
        $rank++;
    }
    
    $_SESSION['success'] = "Perhitungan SAW Pengadaan Stok selesai dilakukan.";
    header("Location: hasil_stok.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Hitung SAW Prioritas Stok</h3>
    </div>
    <div class="card-body">
        
        <?php if(!$is_valid_bobot): ?>
            <div class="info-box danger-box">
                <strong><i class="fas fa-exclamation-triangle"></i> ERROR:</strong> Total bobot kriteria saat ini adalah <?= number_format($tot_bobot, 2) ?>. Total bobot harus bernilai 1.00 untuk melakukan perhitungan SAW. Silakan perbaiki di menu Kriteria Stok.
            </div>
            <a href="kriteria_stok.php" class="btn btn-warning">Perbaiki Bobot</a>
        <?php else: ?>
            <div class="info-box">
                Status Bobot: <strong>Valid (Total = <?= number_format($tot_bobot, 2) ?>)</strong>.<br>
                Proses ini akan menghitung Normalisasi dan Nilai Akhir (V) untuk prioritas pengadaan ikan.
            </div>
            
            <div class="text-center mt-4 mb-4">
                <a href="?proses=1" class="btn btn-success btn-lg"><i class="fas fa-play-circle"></i> Jalankan Perhitungan SAW Stok</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
