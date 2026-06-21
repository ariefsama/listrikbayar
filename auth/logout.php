<?php
/**
 * Logout Pengguna
 *
 * Mengakhiri sesi login pengguna dengan `session_destroy()`, 
 * lalu mengarahkan kembali ke halaman login.
 * Digunakan oleh pelanggan maupun admin dalam sistem Listrik Bayar.
 *
 * @package   listrikbayar\auth
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start();        // Mulai sesi
// Debug hanya aktif jika URL punya ?debug=1 http://localhost/listrikbayar/auth/logout.php?debug=1
if (isset($_GET['debug']) && $_GET['debug'] == '1') {
    echo "<pre>";
    print_r($_SESSION); // Lihat isi session
    echo "</pre>";
    die("DEBUG MODE: Stop di logout.php");
}

// Lanjutkan logout seperti biasa
session_destroy();      // Hapus semua data session

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
header("Location: login.php"); // Kembali ke halaman login
exit;
?>