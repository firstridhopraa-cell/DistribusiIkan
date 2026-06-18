<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'add') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $status = $_POST['status_pelanggan'];
    $prioritas = $_POST['prioritas_pelanggan'];
    $jarak = $_POST['jarak'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $q = "INSERT INTO pelanggan (nama_pelanggan, alamat, no_hp, status_pelanggan, prioritas_pelanggan, jarak) 
          VALUES ('$nama', '$alamat', '$no_hp', '$status', '$prioritas', '$jarak')";
    
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data pelanggan berhasil ditambahkan.";
    } else {
        $_SESSION['error'] = "Gagal menambah data.";
    }
} 
elseif ($action == 'update') {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $status = $_POST['status_pelanggan'];
    $prioritas = $_POST['prioritas_pelanggan'];
    $jarak = $_POST['jarak'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $q = "UPDATE pelanggan SET 
            nama_pelanggan='$nama', 
            alamat='$alamat', 
            no_hp='$no_hp', 
            status_pelanggan='$status', 
            prioritas_pelanggan='$prioritas', 
            jarak='$jarak' 
          WHERE id='$id'";
          
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['error'] = "Gagal update data.";
    }
}
elseif ($action == 'delete') {
    $id = $_GET['id'];
    $q = "DELETE FROM pelanggan WHERE id='$id'";
    if (mysqli_query($conn, $q)) {
        $_SESSION['success'] = "Data pelanggan berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal hapus data.";
    }
}

header("Location: kelola_pelanggan.php");
exit();
