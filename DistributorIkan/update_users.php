<?php
require 'includes/koneksi.php';

$password_hash = password_hash('password123', PASSWORD_DEFAULT);

// Update or Insert admin
$q_admin = "SELECT id FROM users WHERE username='admin'";
$r_admin = mysqli_query($conn, $q_admin);
if(mysqli_num_rows($r_admin) > 0) {
    mysqli_query($conn, "UPDATE users SET password='$password_hash', role='admin' WHERE username='admin'");
    echo "Admin updated.\n";
} else {
    mysqli_query($conn, "INSERT INTO users (username, password, nama, role) VALUES ('admin', '$password_hash', 'Administrator', 'admin')");
    echo "Admin inserted.\n";
}

// Update or Insert pemilik
$q_pemilik = "SELECT id FROM users WHERE username='pemilik'";
$r_pemilik = mysqli_query($conn, $q_pemilik);
if(mysqli_num_rows($r_pemilik) > 0) {
    mysqli_query($conn, "UPDATE users SET password='$password_hash', role='pemilik' WHERE username='pemilik'");
    echo "Pemilik updated.\n";
} else {
    mysqli_query($conn, "INSERT INTO users (username, password, nama, role) VALUES ('pemilik', '$password_hash', 'Pemilik Usaha', 'pemilik')");
    echo "Pemilik inserted.\n";
}

echo "Done.\n";
?>
