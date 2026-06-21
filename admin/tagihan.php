<?php
/**
 * Halaman Data Tagihan Pelanggan
 *
 * Menampilkan daftar tagihan listrik semua pelanggan, lengkap dengan fitur filter berdasarkan bulan dan tahun.
 * Admin dapat melihat status pembayaran, jumlah pemakaian, total tagihan, serta bukti pembayaran jika ada.
 *
 * @package   listrikbayar/admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

include '../config/koneksi.php';
// Ambil daftar bulan
$bulan_list = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

// Ambil filter dari URL jika ada
$filter_bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
$filter_tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : 0;


// Ambil semua tagihan beserta nama pelanggan
$query = "SELECT t.*, p.nama_pelanggan FROM tagihan t
          JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
          WHERE 1";

if ($filter_bulan > 0) {
    $query .= " AND t.bulan = $filter_bulan";
}
if ($filter_tahun > 0) {
    $query .= " AND t.tahun = $filter_tahun";
}

$query .= " ORDER BY t.tahun DESC, t.bulan DESC";

$result = mysqli_query($koneksi, $query);
?>

<?php include 'header.php'; ?>

<h3 class="mb-4">🧾 Data Tagihan Pelanggan</h3>

<!-- Form Filter -->
<form class="row g-3 mb-4" method="GET" action="">
    <div class="col-md-4">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-select">
            <option value="0">-- Semua Bulan --</option>
            <?php foreach ($bulan_list as $no => $nama): ?>
                <option value="<?= $no ?>" <?= $filter_bulan == $no ? 'selected' : '' ?>><?= $nama ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tahun</label>
        <select name="tahun" class="form-select">
            <option value="0">-- Semua Tahun --</option>
            <?php
            $tahun_sekarang = date('Y');
            for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 5; $t--) {
                echo "<option value='$t' " . ($filter_tahun == $t ? 'selected' : '') . ">$t</option>";
            }
            ?>
        </select>
    </div>
    <div class="col-md-4 align-self-end">
        <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
        <a href="tagihan.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<!-- Tabel Data Tagihan -->
<div class="table-responsive">
    <table class="table table-bordered table-striped table-sm">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Jumlah Meter</th>
                <th>Total Tagihan</th>
                <th>Status</th>
                <th>Bukti</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                <td><?= $bulan_list[(int)$row['bulan']] ?></td>
                <td class="text-center"><?= $row['tahun'] ?></td>
                <td class="text-end"><?= $row['jumlah_meter'] ?> kWh</td>
                <td class="text-end">Rp<?= number_format($row['total_tagihan']) ?></td>
                <td class="text-center"><?= ucfirst($row['status']) ?></td>
                <td class="text-center">
                    <?php if ($row['bukti_pembayaran']) { ?>
                        <a href="../uploads/bukti/<?= $row['bukti_pembayaran'] ?>" class="btn btn-info btn-sm" target="_blank">Lihat</a>
                    <?php } else { echo '-'; } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">← Kembali ke Dashboard</a>

<?php include 'footer.php'; ?>
