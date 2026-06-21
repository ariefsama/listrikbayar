<?php
/**
 * Halaman Ubah Password
 *
 * Halaman ini digunakan untuk mengubah password pengguna yang sedang login (admin atau pelanggan).
 * Sistem akan memverifikasi sesi login. Jika pengguna belum login, maka akan diarahkan ke halaman login.
 *
 * @package   listrikbayar\admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

session_start(); // Mulai session untuk mengakses data pengguna yang login
include '../config/koneksi.php'; // Koneksi ke database

// Cek apakah session level tersedia, jika tidak redirect ke halaman login
if (!isset($_SESSION['level'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil level user dari session ('admin' atau 'pelanggan')
$level = $_SESSION['level'];

// Ambil ID user dari session sesuai level
$id_user = $level === 'admin' ? ($_SESSION['id_admin'] ?? null) : ($_SESSION['id_pelanggan'] ?? null);

// Tentukan nama tabel dan kolom ID berdasarkan level user
$tabel = $level === 'admin' ? 'user' : 'pelanggan';
$id_field = $level === 'admin' ? 'id_user' : 'id_pelanggan';

// Jika ID user tidak tersedia (session rusak/tidak valid), logout dan redirect
if (!$id_user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}
?>

<?php include 'header.php'; // Tampilkan header halaman ?>
<div class="container mt-4">
    <h3 class="mb-4">🔒 Ubah Password</h3>

    <?php if (isset($_SESSION['pesan'])): ?>
        <!-- Tampilkan pesan status jika ada (berhasil/gagal dari proses sebelumnya) -->
        <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['pesan']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['pesan'], $_SESSION['jenis']); // Hapus pesan setelah ditampilkan ?>
    <?php endif; ?>

    <!-- Form untuk mengubah password -->
    <form method="POST" action="../proses/proses_ubah_password.php" class="row g-3">

        <!-- Kirim ID user dan level sebagai input tersembunyi -->
        <input type="hidden" name="id_user" value="<?= htmlspecialchars($id_user) ?>">
        <input type="hidden" name="level" value="<?= htmlspecialchars($level) ?>">

        <!-- Input Password Lama -->
        <div class="col-md-6">
            <label class="form-label">Password Lama</label>
            <div class="input-group">
                <input type="password" name="password_lama" class="form-control password-field" required>
                <button class="btn btn-outline-secondary toggle-password" type="button">👁️</button>
            </div>
        </div>

        <!-- Input Password Baru -->
        <div class="col-md-6">
            <label class="form-label">Password Baru</label>
            <div class="input-group">
                <input type="password" name="password_baru" class="form-control password-field" required>
                <button class="btn btn-outline-secondary toggle-password" type="button">👁️</button>
            </div>
        </div>

        <!-- Input Konfirmasi Password Baru -->
        <div class="col-md-6">
            <label class="form-label">Ulangi Password</label>
            <div class="input-group">
                <input type="password" name="konfirmasi_password" class="form-control password-field" required>
                <button class="btn btn-outline-secondary toggle-password" type="button">👁️</button>
            </div>
        </div>

        <!-- Tombol Submit dan Batal -->
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= $level === 'admin' ? 'dashboard.php' : '../pelanggan/dashboard.php' ?>"
                class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; // Tampilkan footer halaman ?>