<?php
/**
 * Halaman Riwayat Pembayaran Pelanggan
 *
 * Menampilkan daftar riwayat pembayaran pelanggan berdasarkan data yang tersimpan di database.
 * Data mencakup bulan, tahun, jumlah meter, total tagihan, biaya admin, total bayar, dan tanggal pembayaran.
 * Hanya pelanggan yang sudah login yang bisa mengakses halaman ini.
 *
 * @package   listrikbayar\pelanggan
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start(); // Mulai session

// Cek jika yang login bukan pelanggan
if ($_SESSION['level'] !== 'pelanggan') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php'; // Koneksi ke database
include 'header.php'; // Navbar pelanggan

// Ambil ID pelanggan dari session
$id_pelanggan = $_SESSION['id_pelanggan'];

// Query riwayat pembayaran berdasarkan ID pelanggan
$query = "SELECT p.*, t.bulan, t.tahun, t.jumlah_meter, t.total_tagihan 
          FROM pembayaran p
          JOIN tagihan t ON p.id_tagihan = t.id_tagihan
          WHERE p.id_pelanggan = $id_pelanggan
          ORDER BY p.tanggal_pembayaran DESC";

$result = mysqli_query($koneksi, $query);
?>

<div class="container mt-4">
    <h4 class="mb-4">📄 Riwayat Pembayaran Saya</h4>

    <!-- Tabel riwayat -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Jumlah Meter</th>
                    <th>Total Tagihan</th>
                    <th>Biaya Admin</th>
                    <th>Total Bayar</th>
                    <th>Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['bulan'] ?></td>
                    <td><?= $row['tahun'] ?></td>
                    <td><?= $row['jumlah_meter'] ?> kWh</td>
                    <td>Rp<?= number_format($row['total_tagihan']) ?></td>
                    <td>Rp<?= number_format($row['biaya_admin']) ?></td>
                    <td>Rp<?= number_format($row['total_bayar']) ?></td>
                    <td><?= $row['tanggal_pembayaran'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Tombol kembali -->
    <a href="dashboard.php" class="btn btn-secondary mt-3">⬅️ Kembali ke Dashboard</a>
</div>

<?php include 'footer.php'; ?>
