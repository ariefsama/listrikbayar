<?php
/**
 * Halaman Login Pengguna
 *
 * Menyediakan form login untuk pelanggan atau admin sistem Listrik Bayar.
 * Menampilkan notifikasi jika login gagal atau jika ada pesan dari session.
 * Proses login dilakukan di `proses/proses_login.php`.
 *
 * @package   listrikbayar\auth
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

session_start(); // Mulai session untuk menyimpan notifikasi atau data login
?>
<!DOCTYPE html>
<html>

<head>
    <title>Login - Listrik Bayar</title>

    <!-- Memuat file CSS Bootstrap dari CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Gaya dasar agar form login di tengah layar */
        body {
            background-color: #f2f2f2;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Gaya kartu login */
        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border: none;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <!-- Container utama Bootstrap -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <!-- Card untuk form login -->
                <div class="card p-4">
                    <h4 class="text-center mb-3">Listrik Bayar</h4>

                    <!-- Notifikasi dari session -->
                    <?php if (isset($_SESSION['pesan'])): ?>
                        <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show" role="alert">
                            <?= $_SESSION['pesan'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>

                    <!-- Notifikasi dari error login -->
                    <?php elseif (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php if ($_GET['error'] == '1'): ?>
                                ❌ Username atau password salah.
                            <?php elseif ($_GET['error'] == 'nonaktif'): ?>
                                ❌ Akun Anda sedang dinonaktifkan. Hubungi admin.
                            <?php else: ?>
                                ❌ Login gagal.
                            <?php endif; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>



                    <!-- Form login -->
                    <form method="POST" action="../proses/proses_login.php">
                        <!-- debug http://localhost/listrikbayar/proses/proses_login.php?debug=1 -->
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                                required>
                        </div>

                        <!-- Tombol login -->
                        <button type="submit" class="btn btn-success w-100">Login</button>
                    </form>
                    <a href="daftar.php" class="btn btn-link">Belum punya akun? Daftar</a>

                </div>
            </div>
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