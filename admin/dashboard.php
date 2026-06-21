<?php
/**
 * Beranda untuk admin aplikasi Listrik Bayar.
 *
 * Menampilkan pesan notifikasi dari session dan menu pengelolaan data untuk admin.
 *
 * PHP version 7/8
 *
 * @category  View
 * @package   listrikbayar/admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @license   https://opensource.org/licenses/MIT MIT License
 * @link      http://localhost/listrikbayar/dashboard.php
 * 
 */

include 'header.php'; ?>

<?php if (isset($_SESSION['pesan'])): ?>
    <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['pesan'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
<?php endif; ?>

<h2>Selamat datang, Admin!</h2>
<p>Gunakan menu di atas untuk mengelola data.</p>

<?php include 'footer.php'; ?>
