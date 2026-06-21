<?php
/**
 * Proses Ubah Password User
 *
 * @package   listrikbayar\proses
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start();
include '../config/koneksi.php';

// Validasi session
if (!isset($_SESSION['level'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil input
$id = $_POST['id_user'];
$level = $_POST['level'];
$password_lama = $_POST['password_lama'];
$password_baru = $_POST['password_baru'];
$konfirmasi = $_POST['konfirmasi_password'];

// Validasi level
if ($level !== 'admin' && $level !== 'pelanggan') {
    $_SESSION['pesan'] = "Level tidak dikenali.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../auth/login.php");
    exit;
}

$tabel = $level === 'admin' ? 'user' : 'pelanggan';
$id_field = $level === 'admin' ? 'id_user' : 'id_pelanggan';

// Ambil password dari database
$stmt = $koneksi->prepare("SELECT password FROM $tabel WHERE $id_field = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$stmt->bind_result($hash_password);
$stmt->fetch();
$stmt->close();

// Verifikasi password lama
if (!password_verify($password_lama, $hash_password)) {
    $_SESSION['pesan'] = "Password lama salah.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../$level/ubah_password.php");
    exit;
}

// Cek konfirmasi password
if ($password_baru !== $konfirmasi) {
    $_SESSION['pesan'] = "Password baru dan konfirmasi tidak cocok.";
    $_SESSION['jenis'] = "warning";
    header("Location: ../$level/ubah_password.php");
    exit;
}

// Hash password baru
$password_baru_hash = password_hash($password_baru, PASSWORD_DEFAULT);

// Update password
$stmt = $koneksi->prepare("UPDATE $tabel SET password = ? WHERE $id_field = ?");
$stmt->bind_param("ss", $password_baru_hash, $id);

if ($stmt->execute()) {
    $_SESSION['pesan'] = "Password berhasil diubah.";
    $_SESSION['jenis'] = "success";
    header("Location: ../$level/dashboard.php");
} else {
    $_SESSION['pesan'] = "Terjadi kesalahan saat mengubah password.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../$level/ubah_password.php");
}
exit;
