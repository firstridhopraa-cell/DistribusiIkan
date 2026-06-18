<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function getHargaSatuan($conn, $id_pelanggan, $id_jenis_ikan) {
    // Cek harga khusus
    $q_khusus = mysqli_query($conn, "SELECT harga_khusus FROM harga_pelanggan WHERE id_pelanggan='$id_pelanggan' AND id_jenis_ikan='$id_jenis_ikan'");
    if(mysqli_num_rows($q_khusus) > 0) {
        $row = mysqli_fetch_assoc($q_khusus);
        return $row['harga_khusus'];
    }
    // Cek harga default
    $q_default = mysqli_query($conn, "SELECT harga_jual_default FROM jenis_ikan WHERE id='$id_jenis_ikan'");
    $row = mysqli_fetch_assoc($q_default);
    return $row['harga_jual_default'];
}

if ($action == 'add') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_jenis_ikan = $_POST['id_jenis_ikan'];
    $jumlah_pesanan = $_POST['jumlah_pesanan'];
    $tanggal_pesanan = $_POST['tanggal_pesanan'];
    $status_pesanan = $_POST['status_pesanan'];
    $status_pembayaran = $_POST['status_pembayaran'];
    
    $jatuh_tempo_pembayaran = empty($_POST['jatuh_tempo_pembayaran']) ? "NULL" : "'".$_POST['jatuh_tempo_pembayaran']."'";
    $tanggal_bayar = empty($_POST['tanggal_bayar']) ? "NULL" : "'".$_POST['tanggal_bayar']."'";

    // Hitung Harga
    $harga_satuan = getHargaSatuan($conn, $id_pelanggan, $id_jenis_ikan);
    $total_harga = $jumlah_pesanan * $harga_satuan;

    $q = "INSERT INTO pesanan (id_pelanggan, id_jenis_ikan, jumlah_pesanan, tanggal_pesanan, harga_satuan, total_harga, status_pesanan, status_pembayaran, tanggal_bayar, jatuh_tempo_pembayaran) 
          VALUES ('$id_pelanggan', '$id_jenis_ikan', '$jumlah_pesanan', '$tanggal_pesanan', '$harga_satuan', '$total_harga', '$status_pesanan', '$status_pembayaran', $tanggal_bayar, $jatuh_tempo_pembayaran)";
    
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data pesanan berhasil ditambahkan. Harga satuan yang digunakan: Rp " . number_format($harga_satuan,0,',','.');
    } else {
        $_SESSION['error'] = "Gagal menambah data.";
    }
} 
elseif ($action == 'update') {
    $id = $_POST['id'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_jenis_ikan = $_POST['id_jenis_ikan'];
    $jumlah_pesanan = $_POST['jumlah_pesanan'];
    $tanggal_pesanan = $_POST['tanggal_pesanan'];
    $status_pesanan = $_POST['status_pesanan'];
    $status_pembayaran = $_POST['status_pembayaran'];
    
    $jatuh_tempo_pembayaran = empty($_POST['jatuh_tempo_pembayaran']) ? "NULL" : "'".$_POST['jatuh_tempo_pembayaran']."'";
    $tanggal_bayar = empty($_POST['tanggal_bayar']) ? "NULL" : "'".$_POST['tanggal_bayar']."'";

    // Hitung Harga
    $harga_satuan = getHargaSatuan($conn, $id_pelanggan, $id_jenis_ikan);
    $total_harga = $jumlah_pesanan * $harga_satuan;

    $q = "UPDATE pesanan SET 
            id_pelanggan='$id_pelanggan', 
            id_jenis_ikan='$id_jenis_ikan', 
            jumlah_pesanan='$jumlah_pesanan', 
            tanggal_pesanan='$tanggal_pesanan', 
            harga_satuan='$harga_satuan', 
            total_harga='$total_harga', 
            status_pesanan='$status_pesanan', 
            status_pembayaran='$status_pembayaran',
            tanggal_bayar=$tanggal_bayar,
            jatuh_tempo_pembayaran=$jatuh_tempo_pembayaran
          WHERE id='$id'";
          
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['error'] = "Gagal update data.";
    }
}
elseif ($action == 'delete') {
    $id = $_GET['id'];
    $q = "DELETE FROM pesanan WHERE id='$id'";
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data pesanan berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal hapus data.";
    }
}

header("Location: kelola_pesanan.php");
exit();
