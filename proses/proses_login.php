<?php
/**
 * Proses Login User (Admin dan Pelanggan)
 *
 * Memverifikasi kredensial login berdasarkan input username dan password. 
 * Jika sesuai, data pengguna akan disimpan ke session dan diarahkan ke dashboard masing-masing.
 * Jika gagal, diarahkan kembali ke halaman login dengan pesan error.
 *
 * @package   listrikbayar\proses
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

// Mulai pengukuran waktu jika mode debug diaktifkan via URL ?debug=1
$debug = isset($_GET['debug']) && $_GET['debug'] == '1';
if ($debug) {
    $start = microtime(true);
}

session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Login sebagai admin
$stmt = $koneksi->prepare("SELECT id_user, username, password FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    if (password_verify($password, $data['password'])) {
        $_SESSION['id_admin'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['level'] = 'admin';

        if ($debug) {
            $end = microtime(true);
            echo "Waktu eksekusi (admin): " . number_format($end - $start, 4) . " detik<br>";
            echo "Penggunaan memori: " . round(memory_get_usage() / 1024, 2) . " KB<br>";
            exit;
        }

        header("Location: ../admin/dashboard.php");
        exit;
    }
}

// Login sebagai pelanggan (cek status & password terpisah)
$stmt = $koneksi->prepare("SELECT id_pelanggan, username, password, status FROM pelanggan WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Username tidak ditemukan
    header("Location: ../auth/login.php?error=1");
    exit;
}

$data = $result->fetch_assoc();

// Jika status nonaktif → langsung tolak login
if ($data['status'] !== 'aktif') {
    header("Location: ../auth/login.php?error=nonaktif");
    exit;
}

// Jika password salah
if (!password_verify($password, $data['password'])) {
    header("Location: ../auth/login.php?error=1");
    exit;
}

// Jika status aktif dan password benar → login berhasil
$_SESSION['id_pelanggan'] = $data['id_pelanggan'];
$_SESSION['username'] = $data['username'];
$_SESSION['level'] = 'pelanggan';

if ($debug) {
    $end = microtime(true);
    echo "Waktu eksekusi (pelanggan): " . number_format($end - $start, 4) . " detik<br>";
    echo "Penggunaan memori: " . round(memory_get_usage() / 1024, 2) . " KB<br>";
    exit;
}

header("Location: ../pelanggan/dashboard.php");
exit;
