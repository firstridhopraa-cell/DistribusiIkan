<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_ikan']);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual_default'];
    $stok = $_POST['stok'];
    $daya_tahan = $_POST['daya_tahan'];

    $q = "INSERT INTO jenis_ikan (nama_ikan, satuan, harga_beli, harga_jual_default, stok, daya_tahan) 
          VALUES ('$nama', '$satuan', '$harga_beli', '$harga_jual', '$stok', '$daya_tahan')";
    
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data jenis ikan berhasil ditambahkan.";
    } else {
        $_SESSION['error'] = "Gagal menambah data.";
    }
} 
elseif ($action == 'update') {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_ikan']);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual_default'];
    $stok = $_POST['stok'];
    $daya_tahan = $_POST['daya_tahan'];

    $q = "UPDATE jenis_ikan SET 
            nama_ikan='$nama', 
            satuan='$satuan', 
            harga_beli='$harga_beli', 
            harga_jual_default='$harga_jual', 
            stok='$stok', 
            daya_tahan='$daya_tahan' 
          WHERE id='$id'";
          
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['error'] = "Gagal update data.";
    }
}
elseif ($action == 'delete') {
    $id = $_GET['id'];
    $q = "DELETE FROM jenis_ikan WHERE id='$id'";
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data jenis ikan berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal hapus data.";
    }
}

header("Location: kelola_ikan.php");
exit();
