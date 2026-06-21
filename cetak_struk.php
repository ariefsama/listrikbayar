<?php

/**
 * Menampilkan dan mencetak struk pembayaran tagihan listrik
 *
 * Halaman ini akan menampilkan struk berdasarkan ID tagihan
 * dari view `view_laporan_pembayaran`, dengan validasi sesi login
 * baik sebagai admin maupun pelanggan.
 *
 * @package   listrikbayar
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start();
include __DIR__ . '../config/koneksi.php';

// Ambil ID tagihan dari URL
$id = $_GET['id'] ?? 0;

// Validasi sesi login
if (!isset($_SESSION['id_admin']) && !isset($_SESSION['id_pelanggan'])) {
    echo "Akses ditolak. Silakan login terlebih dahulu.";
    exit;
}

// Tentukan siapa yang login: admin atau pelanggan
$is_admin = isset($_SESSION['id_admin']);
$is_pelanggan = isset($_SESSION['id_pelanggan']);

// Buat query dasar
$query = "SELECT * FROM view_laporan_pembayaran WHERE id_tagihan = '$id'";

// Jika pelanggan login, batasi hanya data miliknya
if ($is_pelanggan) {
    $id_pelanggan = $_SESSION['id_pelanggan'];
    $query .= " AND id_pelanggan = '$id_pelanggan'";
}

$result = mysqli_query($koneksi, $query);

// Jika data tidak ditemukan
if (!$result || mysqli_num_rows($result) == 0) {
    echo "<h3>Data tidak ditemukan atau bukan milik Anda.</h3>";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Daftar nama bulan
$bulan_list = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        .struk-box {
            width: 450px;
            border: 1px solid #333;
            padding: 20px;
            margin: auto;
        }
        h2 { text-align: center; }
        table { width: 100%; margin-top: 20px; }
        td { padding: 4px 8px; vertical-align: top; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
    </style>
</head>
<body onload="window.print()">
    <div class="struk-box">
        <h2>STRUK PEMBAYARAN LISTRIK</h2>
        <hr>
        <table>
            <tr><td><strong>Nama Pelanggan</strong></td><td>: <?= $data['nama_pelanggan'] ?></td></tr>
            <tr><td><strong>Nomor KWH</strong></td><td>: <?= $data['nomor_kwh'] ?></td></tr>
            <tr><td><strong>Daya</strong></td><td>: <?= number_format($data['daya_listrik']) ?> VA</td></tr>
            <tr><td><strong>Bulan</strong></td><td>: <?= $bulan_list[(int)$data['bulan']] ?></td></tr>
            <tr><td><strong>Tahun</strong></td><td>: <?= $data['tahun'] ?></td></tr>
            <tr><td><strong>Jumlah Meter</strong></td><td>: <?= $data['jumlah_meter'] ?> kWh</td></tr>
            <tr><td><strong>Biaya Admin</strong></td><td>: Rp<?= number_format($data['biaya_admin']) ?></td></tr>
            <tr><td><strong>Total Bayar</strong></td><td>: Rp<?= number_format($data['total_bayar']) ?></td></tr>
            
            <tr><td><strong>Tanggal Pembayaran</strong></td><td>: <?= $data['tanggal_pembayaran'] ?></td></tr>

            <!-- Hanya tampilkan nama admin jika yang login adalah admin -->
            <?php if ($is_admin): ?>
            <tr><td><strong>Petugas</strong></td><td>: <?= $data['nama_admin'] ?></td></tr>
            <?php endif; ?>
        </table>
        <hr>
        <div class="footer">
            Terima kasih telah melakukan pembayaran.<br>
            ~ Aplikasi Listrik Pascabayar ~
        </div>
    </div>
</body>
</html>