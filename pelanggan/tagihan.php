<?php
/**
 * Halaman Daftar Tagihan Pelanggan
 *
 * Menampilkan semua tagihan listrik milik pelanggan yang sedang login.
 * Setiap data tagihan menampilkan bulan, tahun, jumlah meter, total tagihan,
 * status pembayaran, bukti pembayaran (jika ada), dan tombol cetak struk bila sudah lunas.
 *
 * @package   listrikbayar\pelanggan
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start(); // Mulai session

// Cek apakah user yang login adalah pelanggan
if ($_SESSION['level'] !== 'pelanggan') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php'; // Koneksi ke database
include 'header.php'; // Header + navbar pelanggan

// Ambil ID pelanggan dari session
$id_pelanggan = $_SESSION['id_pelanggan'];

// Ambil semua tagihan milik pelanggan ini
$query = "SELECT * FROM tagihan WHERE id_pelanggan = $id_pelanggan ORDER BY tahun DESC, bulan DESC";
$result = mysqli_query($koneksi, $query);

// Daftar nama bulan
$bulan_list = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
?>

<div class="container mt-4">
    <h4 class="mb-4">💡 Daftar Tagihan Saya</h4>

    <!-- Tabel data tagihan -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Jumlah Meter</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $bulan_list[(int)$row['bulan']] ?></td>
                    <td><?= $row['tahun'] ?></td>
                    <td><?= $row['jumlah_meter'] ?> kWh</td>
                    <td>Rp<?= number_format($row['total_tagihan']) ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                    <td>
                        <?php if ($row['bukti_pembayaran']) { ?>
                            <a href="../uploads/bukti/<?= $row['bukti_pembayaran'] ?>" class="btn btn-sm btn-outline-primary" target="_blank">Lihat</a>
                        <?php } else { echo '-'; } ?>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'lunas') { ?>
                            <a href="../cetak_struk.php?id=<?= $row['id_tagihan'] ?>" target="_blank" class="btn btn-sm btn-success">
                                🧾 Cetak Struk
                            </a>
                        <?php } else { echo '-'; } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Tombol kembali ke dashboard -->
    <a href="dashboard.php" class="btn btn-secondary mt-3">⬅️ Kembali</a>
</div>

<?php include 'footer.php'; ?>
