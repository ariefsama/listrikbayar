<?php
/**
 * File Header untuk halaman admin aplikasi Listrik Bayar.
 *
 * File ini memuat:
 * - Pemeriksaan sesi dan hak akses admin
 * - Koneksi ke database
 * - Header HTML beserta Navbar Bootstrap
 *
 * @author  Arief_sama <muhariffi@gmail.com>
 * @package listrikbayar/admin
 */

// akan mengembalikan PHP_SESSION_NONE jika belum ada session aktif.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah yang login adalah admin
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php'; // Koneksi ke database
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin - Listrik Bayar</title>

    <!-- Link Bootstrap CSS Offline -->
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

    <!-- CSS tambahan dari style.css jika ada -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        /* Untuk beri jarak dari atas agar konten tidak ketutupan navbar */
        body {
            padding-top: 70px;
        }
    </style>
</head>

<body>

    <!-- ====== Navigasi Bootstrap ====== -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <!-- Brand / Judul -->
            <a class="navbar-brand" href="dashboard.php">⚡ Listrik Bayar</a>

            <!-- Tombol toggle (collapse) untuk layar kecil -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin"
                aria-controls="navAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Daftar menu -->
            <div class="collapse navbar-collapse" id="navAdmin">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- Link menu navigasi -->
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="penggunaan.php">⚙️ Penggunaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pelanggan.php">👥 Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pembayaran.php">💳 Pembayaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tagihan.php">🧾 Tagihan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="laporan.php">📄 Laporan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ubah_password.php">🔒 Ubah Password</a>
                    </li>
                </ul>

                <!-- Tombol logout di kanan -->
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">🚪 Logout</a>
            </div>
        </div>
    </nav>
    <!-- ====== END Navbar ====== -->

    <!-- Container utama untuk isi halaman -->
    <div class="container">