<?php
/**
 * Halaman Upload Bukti Pembayaran untuk Pelanggan
 *
 * Menampilkan form untuk pelanggan mengunggah bukti pembayaran tagihan listrik yang berstatus 'belum bayar'.
 *
 * @package   listrikbayar\pelanggan
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

session_start(); // Mulai session

// Pastikan yang login adalah pelanggan
if ($_SESSION['level'] !== 'pelanggan') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php'; // Koneksi ke database
include __DIR__ . '/header.php'; // Header pelanggan

$id_pelanggan = $_SESSION['id_pelanggan'];

// Ambil tagihan belum bayar
$result = mysqli_query($koneksi, "SELECT * FROM tagihan WHERE id_pelanggan = $id_pelanggan AND status = 'belum bayar'");
?>

<div class="container mt-4">
    <h4 class="mb-4">📤 Upload Bukti Pembayaran</h4>

    <!-- ✅ Notifikasi jika ada -->
    <?php if (isset($_SESSION['pesan'])): ?>
        <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['pesan'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
    <?php endif; ?>

    <!-- Form Upload -->
    <form action="../proses/proses_upload.php" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Pilih Tagihan</label>
            <select name="id_tagihan" class="form-select" required>
                <option value="">-- Pilih Tagihan --</option>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <option value="<?= $row['id_tagihan'] ?>">
                        Tagihan Bulan <?= $row['bulan'] ?>/<?= $row['tahun'] ?> - Rp<?= number_format($row['total_tagihan']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Bukti (gambar)</label>
            <input type="file" name="bukti" class="form-control" accept="image/*" required>
        </div>

        <div class="row mt-4">
            <div class="col text-start">
                <a href="dashboard.php" class="btn btn-secondary">⬅️ Kembali</a>
            </div>
            <div class="col text-end">
                <button type="submit" class="btn btn-primary">📎 Kirim Bukti</button>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/footer.php'; ?>
