<?php
/**
 * Upload Bukti Pembayaran Tagihan
 *
 * Memproses unggahan bukti pembayaran oleh pelanggan.
 * Menyimpan file bukti ke folder `uploads/bukti/`, lalu mencatat nama file ke tabel `tagihan`.
 *
 * @package   listrikbayar\proses
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

session_start();
include '../config/koneksi.php';

// Ambil data dari form
$id_tagihan = $_POST['id_tagihan'];
$file = $_FILES['bukti'];

// Buat nama file baru
$nama_file = 'bukti_' . $id_tagihan . '_' . time() . '.jpg';
$tujuan = '../uploads/bukti/' . $nama_file;

// Pastikan folder tujuan ada
if (!is_dir('../uploads/bukti')) {
    mkdir('../uploads/bukti', 0777, true); // Buat folder jika belum ada
}

// Coba pindahkan file
if (move_uploaded_file($file['tmp_name'], $tujuan)) {
    // Update ke database
    $update = mysqli_query($koneksi, "UPDATE tagihan SET bukti_pembayaran='$nama_file' WHERE id_tagihan=$id_tagihan");

    if ($update) {
        $_SESSION['pesan'] = 'Bukti pembayaran berhasil diunggah.';
        $_SESSION['jenis'] = 'success';
    } else {
        $_SESSION['pesan'] = 'Upload berhasil, tapi gagal menyimpan ke database.';
        $_SESSION['jenis'] = 'warning';
    }
} else {
    $_SESSION['pesan'] = 'Gagal mengunggah bukti pembayaran.';
    $_SESSION['jenis'] = 'danger';
}

// Redirect ke halaman upload
header("Location: ../pelanggan/upload_bukti.php");
exit;
?>
