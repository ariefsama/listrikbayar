<?php
/**
 * Halaman laporan pembayaran listrik.
 * 
 * Menampilkan data laporan dari view `view_laporan_pembayaran` dengan fitur:
 * - Filter berdasarkan bulan dan tahun
 * - Export data ke PDF dan Excel
 *
 * @author  Arief_sama <muhariffi@gmail.com>
 * @package listrikbayar/admin
 */


include 'header.php';
include '../config/koneksi.php';

// Ambil daftar bulan (1–12)
$bulan_list = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

// Ambil nilai filter dari URL jika ada
$filter_bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
$filter_tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : 0;

// Buat query dasar
$query = "SELECT * FROM view_laporan_pembayaran WHERE 1";

// Tambahkan kondisi jika filter aktif
if ($filter_bulan > 0) {
    $query .= " AND bulan = $filter_bulan";
}
if ($filter_tahun > 0) {
    $query .= " AND tahun = $filter_tahun";
}

$query .= " ORDER BY tahun DESC, bulan DESC";
$result = mysqli_query($koneksi, $query);
?>

<h3 class="mb-4">📄 Laporan Pembayaran Listrik</h3>

<!-- Form Filter -->
<form class="row g-3 mb-4" method="GET" action="">
    <div class="col-md-4">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-select">
            <option value="0">-- Semua Bulan --</option>
            <?php foreach ($bulan_list as $no => $nama): ?>
                <option value="<?= $no ?>" <?= $filter_bulan == $no ? 'selected' : '' ?>>
                    <?= $nama ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tahun</label>
        <select name="tahun" class="form-select">
            <option value="0">-- Semua Tahun --</option>
            <?php
            $tahun_now = date('Y');
            for ($t = $tahun_now; $t >= $tahun_now - 5; $t--) {
                echo "<option value='$t' " . ($filter_tahun == $t ? 'selected' : '') . ">$t</option>";
            }
            ?>
        </select>
    </div>
    <div class="col-md-4 align-self-end">
        <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
        <a href="laporan.php" class="btn btn-secondary">Reset</a>
    </div>
</form>
<!-- fitur export -->
<div class="mb-3">
    <a href="export_pdf.php?bulan=<?= $filter_bulan ?>&tahun=<?= $filter_tahun ?>" class="btn btn-danger btn-sm">📄 Export PDF</a>
    <a href="export_excel.php?bulan=<?= $filter_bulan ?>&tahun=<?= $filter_tahun ?>" class="btn btn-success btn-sm">📊 Export Excel</a>
</div>


<!-- Tabel Laporan -->
<div class="table-responsive">
    <table class="table table-bordered table-striped table-sm">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Nomor KWH</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Daya (VA)</th>
                <th>Jumlah Meter</th>
                <th>Total Bayar</th>
                <th>Biaya Admin</th>
                <th>Tanggal Pembayaran</th>
                <th>Petugas/Admin</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($result) == 0): ?>
            <!-- Jika tidak ada data dalam hasil query, tampilkan satu baris pesan -->
            <tr><td colspan="11" class="text-center">Tidak ada data.</td></tr>
        
        <?php else: $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
            <!-- Loop untuk menampilkan setiap baris data hasil query -->
            <tr>
                <td class="text-center"><?= $no++ ?></td> <!-- Nomor urut -->
                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td> <!-- Nama pelanggan -->
                <td><?= $row['nomor_kwh'] ?></td> <!-- Nomor KWH -->
                <td><?= $bulan_list[(int)$row['bulan']] ?></td> <!-- Nama bulan (konversi angka ke nama) -->
                <td><?= $row['tahun'] ?></td> <!-- Tahun pembayaran -->
                <td class="text-end"><?= number_format($row['daya_listrik']) ?> VA</td> <!-- Daya listrik -->
                <td class="text-end"><?= $row['jumlah_meter'] ?> kWh</td> <!-- Penggunaan listrik -->
                <td class="text-end">Rp<?= number_format($row['total_bayar']) ?></td> <!-- Total bayar -->
                <td class="text-end">Rp<?= number_format($row['biaya_admin']) ?></td> <!-- Biaya admin -->
                <td><?= $row['tanggal_pembayaran'] ?></td> <!-- Tanggal pembayaran -->
                <td><?= htmlspecialchars($row['nama_admin']) ?></td> <!-- Petugas/admin -->
            </tr>
        <?php } endif; ?>
        </tbody>
    </table>
</div>


<a href="dashboard.php" class="btn btn-secondary mt-3">← Kembali</a>

<?php include 'footer.php'; ?>
