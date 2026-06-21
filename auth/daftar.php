<?php
/**
 * Halaman Pendaftaran Pelanggan
 *
 * Menyediakan form bagi pengguna baru untuk mendaftar sebagai pelanggan listrik.
 * Data yang dimasukkan akan disimpan melalui proses di `proses_daftar.php`.
 * Menyertakan pilihan daya listrik dari tabel `tarif`.
 *
 * @package   listrikbayar\auth
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start();
include '../config/koneksi.php';

// Ambil daftar tarif untuk dropdown
$tarif = mysqli_query($koneksi, "SELECT * FROM tarif");
// Debug ambil data tarif
//var_dump(mysqli_fetch_assoc($tarif));
//die();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4 col-md-6 mx-auto">
        <h4 class="mb-4 text-center">📝 Daftar Akun Pelanggan</h4>

        <!-- Notifikasi -->
        <?php if (isset($_SESSION['pesan'])): ?>
            <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show">
                <?= $_SESSION['pesan'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
        <?php endif; ?>

        <!-- Form daftar -->
        <form method="POST" action="proses_daftar.php">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor KWH</label>
                <input name="nomor_kwh" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input name="nama_pelanggan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Pilih Daya Listrik</label>
                <select name="id_tarif" class="form-select" required>
                    <option value="">-- Pilih Daya --</option>
                    <?php while ($t = mysqli_fetch_assoc($tarif)) { ?>
                        <option value="<?= $t['id_tarif'] ?>">
                            <?= $t['daya'] ?> VA - Rp<?= number_format($t['tarifperkwh']) ?>/kWh
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-success w-100">✅ Daftar</button>
            <a href="login.php" class="btn btn-link d-block text-center mt-3">Sudah punya akun? Login</a>
        </form>
    </div>
</div>
    <!-- JavaScript Bootstrap untuk tombol alert -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script untuk auto-hide alert setelah 3 detik -->
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) alert.classList.remove('show');
        }, 3000);
    </script>
</body>
</html>
