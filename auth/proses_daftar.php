<?php
/**
 * Proses Pendaftaran Pelanggan Baru
 *
 * @package   listrikbayar\auth
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Gunakan hash aman
$nomor_kwh = $_POST['nomor_kwh'];
$nama = $_POST['nama_pelanggan'];
$alamat = $_POST['alamat'];
$id_tarif = $_POST['id_tarif'];

// Cek apakah username sudah dipakai
$stmt = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['pesan'] = 'Username sudah digunakan.';
    $_SESSION['jenis'] = 'danger';
    header("Location: daftar.php");
    exit;
}

//  Cek apakah nomor_kwh sudah dipakai
$stmt = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE nomor_kwh = ?");
$stmt->bind_param("s", $nomor_kwh);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $_SESSION['pesan'] = 'Nomor KWH sudah terdaftar.';
    $_SESSION['jenis'] = 'danger';
    header("Location: daftar.php");
    exit;
}

// Simpan data ke database menggunakan prepared statement
$stmt = $koneksi->prepare("INSERT INTO pelanggan (username, password, nomor_kwh, nama_pelanggan, alamat, id_tarif, status) VALUES (?, ?, ?, ?, ?, ?, 'aktif')");
$stmt->bind_param("ssssss", $username, $password, $nomor_kwh, $nama, $alamat, $id_tarif);

if ($stmt->execute()) {
    $_SESSION['pesan'] = 'Akun berhasil dibuat. Silakan login.';
    $_SESSION['jenis'] = 'success';
    header("Location: login.php");
} else {
    $_SESSION['pesan'] = 'Gagal membuat akun. Coba lagi.';
    $_SESSION['jenis'] = 'danger';
    header("Location: daftar.php");
}
exit;
