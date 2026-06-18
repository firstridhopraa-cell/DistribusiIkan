<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/koneksi.php';
require_once '../includes/auth.php';

$query = "SELECT h.*, p.nama_pelanggan, p.status_pelanggan,
          COALESCE((SELECT SUM(total_harga) FROM pesanan WHERE id_pelanggan = p.id), 0) as total_transaksi,
          COALESCE((SELECT COUNT(*) FROM pesanan WHERE id_pelanggan = p.id), 0) as frekuensi
          FROM hasil_pelanggan h 
          JOIN pelanggan p ON h.id_pelanggan = p.id 
          ORDER BY h.ranking ASC";
$result = mysqli_query($conn, $query);

$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$tanggal = date('d') . ' ' . $bulan[(int)date('m')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pelanggan</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; background: #fff; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0 0 5px 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 0; font-size: 14px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #000; padding: 8px; text-align: left; font-size: 14px; }
        .table th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .footer { margin-top: 50px; text-align: right; }
        .footer p { margin-bottom: 80px; }
        .print-btn { display: block; margin: 20px auto; padding: 10px 20px; background: #4361ee; color: #fff; border: none; cursor: pointer; border-radius: 5px; text-align: center; width: 150px;}
        @media print {
            .print-btn { display: none; }
            @page { margin: 1cm; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Cetak / Print</button>
    <div class="header">
        <h1>Usaha Distribusi Ikan Air Tawar</h1>
        <p>Alamat: Jl. Contoh Alamat No. 123, Kota - Telp: 081234567890</p>
    </div>
    
    <h3 class="text-center">Laporan Prioritas Pelanggan Terbaik (Metode SAW)</h3>
    <p>Tanggal Cetak: <?= $tanggal ?></p>
    
    <table class="table">
        <thead>
            <tr>
                <th class="text-center">Ranking</th>
                <th>Nama Pelanggan</th>
                <th>Status Pelanggan</th>
                <th>Total Transaksi</th>
                <th>Frekuensi Pembelian</th>
                <th>Skor Prioritas (V)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="text-center"><?= $row['ranking'] ?></td>
                <td><?= $row['nama_pelanggan'] ?></td>
                <td><?= $row['status_pelanggan'] ?></td>
                <td>Rp <?= number_format($row['total_transaksi'], 0, ',', '.') ?></td>
                <td><?= $row['frekuensi'] ?>x Transaksi</td>
                <td><?= number_format($row['nilai_akhir'], 4) ?></td>
                <td><?= $row['ranking'] <= 3 ? 'Prioritas Utama (Promo)' : 'Standar' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <p><strong>Admin / Manajer Operasional</strong></p>
    </div>
</body>
</html>
