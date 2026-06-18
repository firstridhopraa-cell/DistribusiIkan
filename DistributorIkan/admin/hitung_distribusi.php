<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard_pemilik.php");
    exit();
}
// Validasi Bobot
$q_bobot = mysqli_query($conn, "SELECT SUM(bobot) as total FROM kriteria_distribusi");
$tot_bobot = mysqli_fetch_assoc($q_bobot)['total'];

$is_valid_bobot = (abs($tot_bobot - 1) <= 0.001 || abs($tot_bobot - 100) <= 0.001);

if (isset($_GET['proses']) && $_GET['proses'] == '1' && $is_valid_bobot) {
    // 1. Ambil Nilai Min dan Max per Kriteria (Kolom)
    $kriteria = mysqli_query($conn, "SELECT * FROM kriteria_distribusi");
    $arr_kriteria = [];
    while($k = mysqli_fetch_assoc($kriteria)){
        $id_k = $k['id'];
        // Cari max/min dari tabel nilai_distribusi
        if($k['jenis_kriteria'] == 'benefit'){
            $q_max = mysqli_query($conn, "SELECT MAX(nilai) as m_val FROM nilai_distribusi WHERE id_kriteria='$id_k'");
            $arr_kriteria[$id_k]['ekstrem'] = mysqli_fetch_assoc($q_max)['m_val'];
        } else {
            $q_min = mysqli_query($conn, "SELECT MIN(nilai) as m_val FROM nilai_distribusi WHERE id_kriteria='$id_k'");
            $arr_kriteria[$id_k]['ekstrem'] = mysqli_fetch_assoc($q_min)['m_val'];
        }
        $arr_kriteria[$id_k]['jenis'] = $k['jenis_kriteria'];
        $arr_kriteria[$id_k]['bobot'] = $k['bobot'];
    }

    // 2. Clear hasil
    mysqli_query($conn, "DELETE FROM hasil_distribusi");

    // 3. Ambil Alternatif
    $alternatif = mysqli_query($conn, "SELECT DISTINCT id_pesanan FROM nilai_distribusi");
    $hasil_akhir = [];
    
    while($a = mysqli_fetch_assoc($alternatif)){
        $id_p = $a['id_pesanan'];
        $total_v = 0;
        
        $nilai = mysqli_query($conn, "SELECT id_kriteria, nilai FROM nilai_distribusi WHERE id_pesanan='$id_p'");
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
            'id_pesanan' => $id_p,
            'nilai_akhir' => $total_v
        ];
    }
    
    // Sort array by nilai_akhir DESC
    usort($hasil_akhir, function($a, $b) {
        return $b['nilai_akhir'] <=> $a['nilai_akhir'];
    });
    
    // 4. Save to hasil_distribusi with ranking
    $rank = 1;
    foreach($hasil_akhir as $h){
        $id_p = $h['id_pesanan'];
        $na = $h['nilai_akhir'];
        mysqli_query($conn, "INSERT INTO hasil_distribusi (id_pesanan, nilai_akhir, ranking) VALUES ('$id_p', '$na', '$rank')");
        $rank++;
    }
    
    $_SESSION['success'] = "Perhitungan SAW selesai dilakukan.";
    header("Location: hasil_distribusi.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Hitung SAW Prioritas Distribusi</h3>
    </div>
    <div class="card-body">
        
        <?php if(!$is_valid_bobot): ?>
            <div class="info-box danger-box">
                <strong><i class="fas fa-exclamation-triangle"></i> ERROR:</strong> Total bobot kriteria saat ini adalah <?= number_format($tot_bobot, 2) ?>. Total bobot harus bernilai 1.00 untuk melakukan perhitungan SAW. Silakan perbaiki di menu Kriteria Distribusi.
            </div>
            <a href="kriteria_distribusi.php" class="btn btn-warning">Perbaiki Bobot</a>
        <?php else: ?>
            <div class="info-box">
                Status Bobot: <strong>Valid (Total = <?= number_format($tot_bobot, 2) ?>)</strong>.<br>
                Proses ini akan mengambil data dari Matriks Nilai Awal, melakukan perhitungan Normalisasi (Matriks R), lalu mengalikannya dengan bobot untuk mencari Nilai Akhir (Preferensi V).
            </div>
            
            <div class="text-center mt-4 mb-4">
                <a href="?proses=1" class="btn btn-success btn-lg"><i class="fas fa-play-circle"></i> Jalankan Perhitungan SAW</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
