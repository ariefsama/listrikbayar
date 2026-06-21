<?php
/**
 * Proses Edit Data Pelanggan
 *
 * Menerima data dari form edit pelanggan dan mengupdate informasi pelanggan di database.
 * Menambahkan validasi metode akses, pengecekan duplikat, dan notifikasi hasil update menggunakan session.
 *
 * @package   listrikbayar\proses
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

session_start(); // Aktifkan session
include '../config/koneksi.php';

// Cegah akses langsung tanpa POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['pesan'] = "⚠️ Akses tidak valid!";
    $_SESSION['jenis'] = "danger";
    header("Location: ../admin/pelanggan.php");
    exit;
}

// Ambil data dari form
$id          = $_POST['id_pelanggan'];
$username    = $_POST['username'];
$nomor_kwh   = $_POST['nomor_kwh'];
$nama        = $_POST['nama_pelanggan'];
$alamat      = $_POST['alamat'];
$id_tarif    = $_POST['id_tarif'];

// Validasi duplikat username atau nomor_kwh pada pelanggan lain
$cek = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE (username = ? OR nomor_kwh = ?) AND id_pelanggan != ?");
$cek->bind_param("ssi", $username, $nomor_kwh, $id);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    $_SESSION['pesan'] = "❌ Username atau Nomor KWH sudah digunakan oleh pelanggan lain.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../admin/pelanggan_edit.php?id=$id");
    exit;
}
$cek->close();

// Ambil data lama untuk cek apakah ada perubahan
$stmt = $koneksi->prepare("SELECT username, nomor_kwh, nama_pelanggan, alamat, id_tarif FROM pelanggan WHERE id_pelanggan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($old_username, $old_kwh, $old_nama, $old_alamat, $old_tarif);
$stmt->fetch();
$stmt->close();

if (
    $username === $old_username &&
    $nomor_kwh === $old_kwh &&
    $nama === $old_nama &&
    $alamat === $old_alamat &&
    $id_tarif == $old_tarif
) {
    $_SESSION['pesan'] = "ℹ️ Tidak ada perubahan data yang disimpan.";
    $_SESSION['jenis'] = "info";
    header("Location: ../admin/pelanggan.php");
    exit;
}

// Update data menggunakan prepared statement
$stmt = $koneksi->prepare("UPDATE pelanggan SET 
    username = ?, 
    nomor_kwh = ?, 
    nama_pelanggan = ?, 
    alamat = ?, 
    id_tarif = ?
    WHERE id_pelanggan = ?");
$stmt->bind_param("sssssi", $username, $nomor_kwh, $nama, $alamat, $id_tarif, $id);

if ($stmt->execute()) {
    $_SESSION['pesan'] = "✅ Data pelanggan berhasil diperbarui.";
    $_SESSION['jenis'] = "success";
} else {
    $_SESSION['pesan'] = "❌ Gagal memperbarui data pelanggan.";
    $_SESSION['jenis'] = "danger";
}

$stmt->close();

// Redirect kembali ke daftar pelanggan
header("Location: ../admin/pelanggan.php");
exit;
