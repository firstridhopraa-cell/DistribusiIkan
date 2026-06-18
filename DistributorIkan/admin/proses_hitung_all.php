<?php
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

if (!in_array($_SESSION['role'], ['admin', 'pemilik'])) {
    header("Location: login.php");
    exit;
}

// ---------------------------------------------------------
// 1. GENERATE NILAI DISTRIBUSI
// ---------------------------------------------------------
$q_pesanan = mysqli_query($conn, "SELECT ps.*, p.prioritas_pelanggan, p.jarak, j.stok FROM pesanan ps JOIN pelanggan p ON ps.id_pelanggan = p.id JOIN jenis_ikan j ON ps.id_jenis_ikan = j.id WHERE ps.status_pesanan IN ('Pending', 'Diproses')");
mysqli_query($conn, "DELETE FROM nilai_distribusi");
while ($row = mysqli_fetch_assoc($q_pesanan)) {
    $id_pesanan = $row['id'];
    $c1 = $row['jumlah_pesanan'];
    $c2 = $row['jarak'];
    $c3 = $row['prioritas_pelanggan'];
    $tgl_pesan = strtotime($row['tanggal_pesanan']);
    $now = time();
    $c4 = max(1, round(abs($now - $tgl_pesan) / 3600)); 
    $stok = $row['stok'];
    $jml = $row['jumlah_pesanan'];
    if ($stok >= $jml) { $c5 = 100; } elseif ($stok > 0) { $c5 = 50; } else { $c5 = 0; }
    $c6 = $row['total_harga'];
    $kriteria = ['C1'=>$c1, 'C2'=>$c2, 'C3'=>$c3, 'C4'=>$c4, 'C5'=>$c5, 'C6'=>$c6];
    foreach ($kriteria as $kode => $nilai) {
        $q_k = mysqli_query($conn, "SELECT id FROM kriteria_distribusi WHERE kode_kriteria='$kode'");
        if (mysqli_num_rows($q_k) > 0) {
            $id_k = mysqli_fetch_assoc($q_k)['id'];
            mysqli_query($conn, "INSERT INTO nilai_distribusi (id_pesanan, id_kriteria, nilai) VALUES ('$id_pesanan', '$id_k', '$nilai')");
        }
    }
}

// ---------------------------------------------------------
// 2. HITUNG SAW DISTRIBUSI
// ---------------------------------------------------------
$kriteria = mysqli_query($conn, "SELECT * FROM kriteria_distribusi");
$arr_kriteria = [];
while($k = mysqli_fetch_assoc($kriteria)){
    $id_k = $k['id'];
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
mysqli_query($conn, "DELETE FROM hasil_distribusi");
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
        if($jenis == 'benefit'){ $r = ($ekstrem > 0) ? ($x / $ekstrem) : 0; } else { $r = ($x > 0) ? ($ekstrem / $x) : 0; }
        $total_v += $r * $bobot;
    }
    $hasil_akhir[] = ['id_pesanan' => $id_p, 'nilai_akhir' => $total_v];
}
usort($hasil_akhir, function($a, $b) { return $b['nilai_akhir'] <=> $a['nilai_akhir']; });
$rank = 1;
foreach($hasil_akhir as $h){
    $id_p = $h['id_pesanan'];
    $na = $h['nilai_akhir'];
    mysqli_query($conn, "INSERT INTO hasil_distribusi (id_pesanan, nilai_akhir, ranking) VALUES ('$id_p', '$na', '$rank')");
    $rank++;
}


// ---------------------------------------------------------
// 3. GENERATE NILAI STOK
// ---------------------------------------------------------
$q_ikan = mysqli_query($conn, "SELECT * FROM jenis_ikan");
mysqli_query($conn, "DELETE FROM nilai_stok");
while ($row = mysqli_fetch_assoc($q_ikan)) {
    $id_ikan = $row['id'];
    $c1 = $row['stok'];
    $q_permintaan = mysqli_query($conn, "SELECT SUM(jumlah_pesanan) as tot FROM pesanan WHERE id_jenis_ikan='$id_ikan'");
    $c2 = mysqli_fetch_assoc($q_permintaan)['tot'] ?? 0;
    $c3 = $row['harga_beli'];
    $c4 = $row['harga_jual_default'];
    $c5 = $row['harga_jual_default'] - $row['harga_beli'];
    $c6 = $row['daya_tahan'];
    $kriteria = ['C1'=>$c1, 'C2'=>$c2, 'C3'=>$c3, 'C4'=>$c4, 'C5'=>$c5, 'C6'=>$c6];
    foreach ($kriteria as $kode => $nilai) {
        $q_k = mysqli_query($conn, "SELECT id FROM kriteria_stok WHERE kode_kriteria='$kode'");
        if (mysqli_num_rows($q_k) > 0) {
            $id_k = mysqli_fetch_assoc($q_k)['id'];
            mysqli_query($conn, "INSERT INTO nilai_stok (id_jenis_ikan, id_kriteria, nilai) VALUES ('$id_ikan', '$id_k', '$nilai')");
        }
    }
}

// ---------------------------------------------------------
// 4. HITUNG SAW STOK
// ---------------------------------------------------------
$kriteria = mysqli_query($conn, "SELECT * FROM kriteria_stok");
$arr_kriteria = [];
while($k = mysqli_fetch_assoc($kriteria)){
    $id_k = $k['id'];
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
mysqli_query($conn, "DELETE FROM hasil_stok");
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
        if($jenis == 'benefit'){ $r = ($ekstrem > 0) ? ($x / $ekstrem) : 0; } else { $r = ($x > 0) ? ($ekstrem / $x) : 0; }
        $total_v += $r * $bobot;
    }
    $hasil_akhir[] = ['id_jenis_ikan' => $id_ikan, 'nilai_akhir' => $total_v];
}
usort($hasil_akhir, function($a, $b) { return $b['nilai_akhir'] <=> $a['nilai_akhir']; });
$rank = 1;
foreach($hasil_akhir as $h){
    $id_ikan = $h['id_jenis_ikan'];
    $na = $h['nilai_akhir'];
    mysqli_query($conn, "INSERT INTO hasil_stok (id_jenis_ikan, nilai_akhir, ranking) VALUES ('$id_ikan', '$na', '$rank')");
    $rank++;
}


// ---------------------------------------------------------
// 5. GENERATE NILAI PELANGGAN
// ---------------------------------------------------------
$q_pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
mysqli_query($conn, "DELETE FROM nilai_pelanggan");
while ($row = mysqli_fetch_assoc($q_pelanggan)) {
    $id_pelanggan = $row['id'];
    $q_trans = mysqli_query($conn, "SELECT SUM(total_harga) as tot FROM pesanan WHERE id_pelanggan='$id_pelanggan' AND status_pesanan='Selesai'");
    $c1 = mysqli_fetch_assoc($q_trans)['tot'] ?? 0;
    $q_freq = mysqli_query($conn, "SELECT COUNT(*) as tot FROM pesanan WHERE id_pelanggan='$id_pelanggan'");
    $c2 = mysqli_fetch_assoc($q_freq)['tot'] ?? 0;
    $q_tepat = mysqli_query($conn, "SELECT COUNT(*) as tot FROM pesanan WHERE id_pelanggan='$id_pelanggan' AND status_pembayaran='Tepat Waktu'");
    $c3 = mysqli_fetch_assoc($q_tepat)['tot'] ?? 0;
    $c4 = $row['jarak'];
    if($row['status_pelanggan'] == 'Utama') $c5 = 100; elseif($row['status_pelanggan'] == 'Tetap') $c5 = 70; else $c5 = 40;
    $kriteria = ['C1'=>$c1, 'C2'=>$c2, 'C3'=>$c3, 'C4'=>$c4, 'C5'=>$c5];
    foreach ($kriteria as $kode => $nilai) {
        $q_k = mysqli_query($conn, "SELECT id FROM kriteria_pelanggan WHERE kode_kriteria='$kode'");
        if (mysqli_num_rows($q_k) > 0) {
            $id_k = mysqli_fetch_assoc($q_k)['id'];
            mysqli_query($conn, "INSERT INTO nilai_pelanggan (id_pelanggan, id_kriteria, nilai) VALUES ('$id_pelanggan', '$id_k', '$nilai')");
        }
    }
}

// ---------------------------------------------------------
// 6. HITUNG SAW PELANGGAN
// ---------------------------------------------------------
$kriteria = mysqli_query($conn, "SELECT * FROM kriteria_pelanggan");
$arr_kriteria = [];
while($k = mysqli_fetch_assoc($kriteria)){
    $id_k = $k['id'];
    if($k['jenis_kriteria'] == 'benefit'){
        $q_max = mysqli_query($conn, "SELECT MAX(nilai) as m_val FROM nilai_pelanggan WHERE id_kriteria='$id_k'");
        $arr_kriteria[$id_k]['ekstrem'] = mysqli_fetch_assoc($q_max)['m_val'];
    } else {
        $q_min = mysqli_query($conn, "SELECT MIN(nilai) as m_val FROM nilai_pelanggan WHERE id_kriteria='$id_k'");
        $arr_kriteria[$id_k]['ekstrem'] = mysqli_fetch_assoc($q_min)['m_val'];
    }
    $arr_kriteria[$id_k]['jenis'] = $k['jenis_kriteria'];
    $arr_kriteria[$id_k]['bobot'] = $k['bobot'];
}
mysqli_query($conn, "DELETE FROM hasil_pelanggan");
$alternatif = mysqli_query($conn, "SELECT DISTINCT id_pelanggan FROM nilai_pelanggan");
$hasil_akhir = [];
while($a = mysqli_fetch_assoc($alternatif)){
    $id_p = $a['id_pelanggan'];
    $total_v = 0;
    $nilai = mysqli_query($conn, "SELECT id_kriteria, nilai FROM nilai_pelanggan WHERE id_pelanggan='$id_p'");
    while($n = mysqli_fetch_assoc($nilai)){
        $id_k = $n['id_kriteria'];
        $x = $n['nilai'];
        $ekstrem = $arr_kriteria[$id_k]['ekstrem'];
        $jenis = $arr_kriteria[$id_k]['jenis'];
        $bobot = $arr_kriteria[$id_k]['bobot'];
        if($jenis == 'benefit'){ $r = ($ekstrem > 0) ? ($x / $ekstrem) : 0; } else { $r = ($x > 0) ? ($ekstrem / $x) : 0; }
        $total_v += $r * $bobot;
    }
    $hasil_akhir[] = ['id_pelanggan' => $id_p, 'nilai_akhir' => $total_v];
}
usort($hasil_akhir, function($a, $b) { return $b['nilai_akhir'] <=> $a['nilai_akhir']; });
$rank = 1;
foreach($hasil_akhir as $h){
    $id_p = $h['id_pelanggan'];
    $na = $h['nilai_akhir'];
    mysqli_query($conn, "INSERT INTO hasil_pelanggan (id_pelanggan, nilai_akhir, ranking) VALUES ('$id_p', '$na', '$rank')");
    $rank++;
}

$_SESSION['success'] = "Hasil prioritas berhasil diperbarui.";
if ($_SESSION['role'] == 'admin') {
    header("Location: index.php");
} else {
    header("Location: dashboard_pemilik.php");
}
exit;
?>
