<?php
/**
 * Proses Tambah Data Pelanggan Baru oleh Admin
 *
 * Script ini menerima data dari form tambah pelanggan, memeriksa duplikat username dan nomor_kwh,
 * lalu menyimpan data baru ke tabel `pelanggan` jika valid, disertai notifikasi hasil.
 *
 * @package   listrikbayar\proses
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

include '../config/koneksi.php';
session_start(); // Diperlukan untuk menyimpan notifikasi

// Ambil data dari form
$username    = $_POST['username'];
$password    = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi dengan password_hash
$nomor_kwh   = $_POST['nomor_kwh'];
$nama        = $_POST['nama_pelanggan'];
$alamat      = $_POST['alamat'];
$id_tarif    = $_POST['id_tarif'];

// Validasi duplikat username dan nomor_kwh
$cek = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE username = ? OR nomor_kwh = ?");
$cek->bind_param("ss", $username, $nomor_kwh);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    $_SESSION['pesan'] = "Username atau Nomor KWH sudah digunakan.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../admin/pelanggan_tambah.php");
    exit;
}

// Proses simpan ke database
$stmt = $koneksi->prepare("INSERT INTO pelanggan (username, password, nomor_kwh, nama_pelanggan, alamat, id_tarif, status) VALUES (?, ?, ?, ?, ?, ?, 'aktif')");
$stmt->bind_param("ssssss", $username, $password, $nomor_kwh, $nama, $alamat, $id_tarif);

if ($stmt->execute()) {
    $_SESSION['pesan'] = "Data pelanggan berhasil ditambahkan.";
    $_SESSION['jenis'] = "success";
    header("Location: ../admin/pelanggan.php");
} else {
    $_SESSION['pesan'] = "Gagal menambahkan data pelanggan.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../admin/pelanggan_tambah.php");
}
exit;
