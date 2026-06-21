<?php
/**
 * Form Input Penggunaan Listrik
 *
 * Halaman ini digunakan oleh admin untuk mencatat data penggunaan listrik pelanggan.
 * Admin diminta memilih pelanggan aktif, lalu mengisi bulan, tahun, meter awal, dan meter akhir.
 *
 * @package   listrikbayar/admin
 * @version   1.2
 */

include '../config/koneksi.php';
session_start();

// Ambil daftar pelanggan aktif
$pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan, nama_pelanggan, nomor_kwh FROM pelanggan WHERE status = 'aktif'");

// Ambil data sebelumnya dari session jika ada
$old = $_SESSION['old'] ?? [
    'id_pelanggan' => '',
    'bulan'        => '',
    'tahun'        => '',
    'meter_awal'   => ''
];
unset($_SESSION['old']); // Hapus setelah digunakan
?>

<?php include 'header.php'; ?>

<?php if (isset($_SESSION['pesan'])): ?>
    <div class="alert alert-<?= $_SESSION['jenis'] ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['pesan'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
<?php endif; ?>

<h3 class="mb-4">⚡ Input Penggunaan Listrik</h3>

<form action="../proses/proses_penggunaan.php" method="POST" class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Pilih Pelanggan</label>
        <select name="id_pelanggan" class="form-select" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while ($p = mysqli_fetch_assoc($pelanggan)) {
                $selected = ($old['id_pelanggan'] == $p['id_pelanggan']) ? 'selected' : '';
            ?>
                <option value="<?= $p['id_pelanggan'] ?>" <?= $selected ?>>
                    <?= $p['nama_pelanggan'] ?> (KWH: <?= $p['nomor_kwh'] ?>)
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Bulan</label>
        <input type="number" name="bulan" class="form-control" min="1" max="12" required
               value="<?= htmlspecialchars($old['bulan']) ?>">
    </div>

    <div class="col-md-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control" min="2000" max="<?= date('Y')+1 ?>" required
               value="<?= htmlspecialchars($old['tahun']) ?>">
    </div>

    <div class="col-md-6">
        <label class="form-label">Meter Awal</label>
        <input type="number" name="meter_awal" class="form-control" min="0" required
               value="<?= htmlspecialchars($old['meter_awal']) ?>">
    </div>

    <div class="col-md-6">
        <label class="form-label">Meter Akhir</label>
        <!-- Tidak diisi dengan value agar admin isi ulang -->
        <input type="number" name="meter_akhir" class="form-control" min="0" required>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">💾 Simpan Penggunaan</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </div>
</form>

<?php include 'footer.php'; ?>
