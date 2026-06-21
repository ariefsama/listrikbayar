<?php
/**
 * Formulir untuk mengedit data pelanggan.
 *
 * Menampilkan data pelanggan berdasarkan `id_pelanggan` dan menyediakan
 * formulir untuk mengubah data seperti username, nomor KWH, nama, alamat, dan tarif listrik.
 *
 * @author Arief_sama <muhariffi@gmail.com>
 * @package listrikbayar/admin
 */
include '../config/koneksi.php';

// Ambil data pelanggan berdasarkan ID
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan=$id"));

// Ambil semua pilihan tarif untuk select
$tarif = mysqli_query($koneksi, "SELECT * FROM tarif");
?>

<?php include 'header.php'; ?>
<?php if (isset($_SESSION['pesan'])): ?>
    <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['pesan'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
<?php endif; ?>

<h3 class="mb-4">✏️ Edit Data Pelanggan</h3>

<form action="../proses/proses_pelanggan_edit.php" method="POST" class="row g-3">

    <!-- Kirim ID tersembunyi -->
    <input type="hidden" name="id_pelanggan" value="<?= $data['id_pelanggan'] ?>">

    <div class="col-md-6">
        <label class="form-label">Username</label>
        <input type="text" name="username" value="<?= $data['username'] ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nomor KWH</label>
        <input type="text" name="nomor_kwh" value="<?= $data['nomor_kwh'] ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="nama_pelanggan" value="<?= $data['nama_pelanggan'] ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required><?= $data['alamat'] ?></textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Daya (Tarif)</label>
        <select name="id_tarif" class="form-select" required>
            <?php while ($row = mysqli_fetch_assoc($tarif)) { ?>
                <option value="<?= $row['id_tarif'] ?>" <?= $data['id_tarif'] == $row['id_tarif'] ? 'selected' : '' ?>>
                    <?= $row['daya'] ?> VA - Rp<?= number_format($row['tarifperkwh']) ?>/kWh
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
        <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
    </div>

</form>

<?php include 'footer.php'; ?>
