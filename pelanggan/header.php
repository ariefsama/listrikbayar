<?php
/**
 * Header Tampilan Pelanggan
 *
 * Menyediakan layout navbar tetap di atas halaman untuk pengguna level pelanggan.
 * Memastikan sesi aktif dan hanya pengguna dengan level 'pelanggan' yang dapat mengakses.
 * Navbar ini digunakan di semua halaman pelanggan seperti dashboard, tagihan, riwayat, dan upload bukti.
 *
 * @package   listrikbayar\pelanggan
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
// Cek dan mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan hanya pelanggan yang bisa mengakses
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'pelanggan') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Pelanggan - Listrik Bayar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tambahan style opsional -->
    <style>
        body {
            padding-top: 70px;
        }
    </style>
</head>

<body>

    <!-- Navbar pelanggan -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">🔌 Listrik Bayar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPelanggan">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPelanggan">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="tagihan.php">💡 Tagihan</a></li>
                    <li class="nav-item"><a class="nav-link" href="riwayat.php">📄 Riwayat</a></li>
                    <li class="nav-item"><a class="nav-link" href="upload_bukti.php">📤 Upload Bukti</a></li>
                    <li class="nav-item"><a class="nav-link" href="ubah_password.php">🔒 Ubah Password</a></li>
                </ul>
                <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>