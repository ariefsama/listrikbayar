<?php
/**
 * Halaman Kelola Pembayaran
 *
 * Menampilkan daftar tagihan yang sudah memiliki bukti pembayaran, memungkinkan admin 
 * untuk memfilter data berdasarkan bulan/tahun, melihat bukti transfer, melakukan konfirmasi pembayaran,
 * dan mencetak struk jika status telah lunas.
 *
 * @package   listrikbayar/admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

include '../config/koneksi.php';

// Daftar bulan
$bulan_list = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

// Ambil filter dari URL
$filter_bulan = $_GET['bulan'] ?? 0;
$filter_tahun = $_GET['tahun'] ?? 0;

// Query dasar
$query = "SELECT t.*, p.nama_pelanggan
          FROM tagihan t
          JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
          WHERE t.bukti_pembayaran IS NOT NULL";

// Tambah filter jika ada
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

<h3 class="mb-4">💳 Kelola Pembayaran</h3>

<!-- Form Filter -->
<form class="row g-3 mb-4" method="GET" action="">
    <div class="col-md-4">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-select">
            <option value="0">-- Semua Bulan --</option>
            <?php foreach ($bulan_list as $key => $nama): ?>
                <option value="<?= $key ?>" <?= $filter_bulan == $key ? 'selected' : '' ?>><?= $nama ?></option>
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
        <a href="pembayaran.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<!-- Tabel Pembayaran -->
<div class="table-responsive">
    <table class="table table-bordered table-striped table-sm align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Jumlah Meter</th>
                <th>Total</th>
                <th>Status</th>
                <th>Bukti</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data untuk filter ini.</td>
                </tr>
            <?php else:
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td class="text-center"><?= $bulan_list[(int) $row['bulan']] ?></td>
                        <td class="text-center"><?= $row['tahun'] ?></td>
                        <td class="text-end"><?= $row['jumlah_meter'] ?> kWh</td>
                        <td class="text-end">Rp<?= number_format($row['total_tagihan']) ?></td>
                        <td class="text-center"><?= ucfirst($row['status']) ?></td>
                        <td class="text-center">
                            <a href="../uploads/bukti/<?= $row['bukti_pembayaran'] ?>" target="_blank"
                                class="btn btn-info btn-sm">Lihat</a>
                        </td>
                        <td class="text-center">
                            <?php if ($row['status'] !== 'lunas') { ?>
                                <form method="POST" action="../proses/proses_konfirmasi.php"
                                    onsubmit="return confirm('Konfirmasi tagihan ini?')">
                                    <input type="hidden" name="id_tagihan" value="<?= $row['id_tagihan'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm">✔️ Konfirmasi</button>
                                </form>
                            <?php } else { ?>
                                 <!-- Tombol cetak struk -->
                                 <a href="../cetak_struk.php?id=<?= $row['id_tagihan'] ?>" target="_blank" class="btn btn-primary btn-sm">🧾 Cetak Struk</a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php }endif; ?>
        </tbody>
    </table>
</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">← Kembali ke Dashboard</a>

<?php include 'footer.php'; ?>