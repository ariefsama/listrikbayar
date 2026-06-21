<?php
/**
 * Proses Verifikasi Pembayaran oleh Admin
 *
 * Mengubah status tagihan menjadi "lunas". TRIGGER di database akan otomatis membuat entri ke tabel pembayaran.
 *
 * @package   listrikbayar\proses
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
session_start();
include '../config/koneksi.php';

$id_tagihan = $_POST['id_tagihan'];

// Update status menjadi "lunas"
$query = "UPDATE tagihan SET status = 'lunas' WHERE id_tagihan = $id_tagihan";
mysqli_query($koneksi, $query);

// Karena di database sudah ada TRIGGER, maka otomatis akan:
// - Tambahkan entri ke tabel pembayaran
// - Isi tanggal, biaya admin, dll

header("Location: ../admin/pembayaran.php");
?>
