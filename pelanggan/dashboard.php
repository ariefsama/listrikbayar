<?php
/**
 * Dashboard Pelanggan
 *
 * Halaman utama setelah pelanggan login. Menampilkan sambutan dan notifikasi jika ada.
 * Hanya dapat diakses oleh pengguna dengan level "pelanggan".
 *
 * @package   listrikbayar\pelanggan
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start(); // Mulai session

// Pastikan hanya pelanggan yang bisa mengakses
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'pelanggan') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';
include 'header.php'; // Navbar pelanggan
?>

<!-- Konten utama dashboard, ditengah -->
<div class="container d-flex align-items-center justify-content-center" style="min-height: 75vh;">
    <div class="text-center">

        <!-- Judul -->
        <h3 class="mb-3">🔌 Dashboard Pelanggan</h3>

        <!-- Pesan notifikasi jika ada -->
        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show" role="alert">
                <?= $_SESSION['pesan'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
        <?php endif; ?>

        <!-- Selamat datang -->
        <p>Selamat datang, <strong><?= $_SESSION['username'] ?? 'Pelanggan' ?></strong>!</p>

    </div>
</div>

<?php include 'footer.php'; ?>
