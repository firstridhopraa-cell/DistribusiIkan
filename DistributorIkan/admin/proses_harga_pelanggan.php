<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_jenis_ikan = $_POST['id_jenis_ikan'];
    $harga_khusus = $_POST['harga_khusus'];

    // Cek apakah sudah ada harga khusus untuk pelanggan dan ikan ini
    $cek = mysqli_query($conn, "SELECT id FROM harga_pelanggan WHERE id_pelanggan='$id_pelanggan' AND id_jenis_ikan='$id_jenis_ikan'");
    if(mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = "Harga khusus untuk pelanggan dan jenis ikan tersebut sudah ada! Gunakan fitur edit.";
    } else {
        $q = "INSERT INTO harga_pelanggan (id_pelanggan, id_jenis_ikan, harga_khusus) 
              VALUES ('$id_pelanggan', '$id_jenis_ikan', '$harga_khusus')";
        
        if (mysqli_query($conn, $q)) {
            $_SESSION['success'] = "Harga khusus berhasil ditambahkan.";
        } else {
            $_SESSION['error'] = "Gagal menambah data.";
        }
    }
} 
elseif ($action == 'update') {
    $id = $_POST['id'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_jenis_ikan = $_POST['id_jenis_ikan'];
    $harga_khusus = $_POST['harga_khusus'];

    $q = "UPDATE harga_pelanggan SET 
            id_pelanggan='$id_pelanggan', 
            id_jenis_ikan='$id_jenis_ikan', 
            harga_khusus='$harga_khusus' 
          WHERE id='$id'";
          
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['error'] = "Gagal update data.";
    }
}
elseif ($action == 'delete') {
    $id = $_GET['id'];
    $q = "DELETE FROM harga_pelanggan WHERE id='$id'";
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Harga khusus berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal hapus data.";
    }
}

header("Location: kelola_harga_pelanggan.php");
exit();
