<?php
/**
 * Form Tambah Data Pelanggan
 *
 * Halaman ini menampilkan form untuk menambahkan pelanggan baru ke sistem Listrik Bayar.
 * Data yang dimasukkan akan diproses oleh `proses_pelanggan_tambah.php`.
 *
 * @package   listrikbayar/admin
 * @author    Arief_ama <muhariffi@gmail.com>
 * @version   1.0
 */

include '../config/koneksi.php';

// Ambil semua data tarif untuk dropdown
$tarif = mysqli_query($koneksi, "SELECT * FROM tarif");
?>

<?php include 'header.php'; ?>

<?php if (isset($_SESSION['pesan'])): ?>
    <div class="alert alert-<?= $_SESSION['jenis'] ?>">
        <?= $_SESSION['pesan'] ?>
    </div>
    <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
<?php endif; ?>


<h3 class="mb-4">➕ Tambah Data Pelanggan Baru</h3>

<form action="../proses/proses_pelanggan_tambah.php" method="POST" class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nomor KWH</label>
        <input type="text" name="nomor_kwh" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="2" required></textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Pilih Daya (Tarif)</label>
        <select name="id_tarif" class="form-select" required>
            <option value="">-- Pilih --</option>
            <?php while ($row = mysqli_fetch_assoc($tarif)) { ?>
                <option value="<?= $row['id_tarif'] ?>">
                    <?= $row['daya'] ?> VA - Rp<?= number_format($row['tarifperkwh']) ?>/kWh
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-success">💾 Simpan</button>
        <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
    </div>
</form>

<?php include 'footer.php'; ?>
