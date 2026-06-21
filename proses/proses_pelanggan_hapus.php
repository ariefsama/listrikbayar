<?php
/**
 * Proses Hapus Pelanggan dan Seluruh Datanya
 *
 * Menghapus data pelanggan beserta seluruh data terkait dari tabel:
 * - penggunaan
 * - tagihan
 * - (opsional: pembayaran)
 *
 * @package   listrikbayar\proses
 */

include '../config/koneksi.php';
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Nonaktifkan foreign key check sementara (jika tidak pakai ON DELETE CASCADE)
    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=0");

    // Hapus data penggunaan
    $stmt1 = $koneksi->prepare("DELETE FROM penggunaan WHERE id_pelanggan = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();

    // Hapus data tagihan
    $stmt2 = $koneksi->prepare("DELETE FROM tagihan WHERE id_pelanggan = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();

    // (Opsional) Hapus data pembayaran
    $stmt3 = $koneksi->prepare("DELETE FROM pembayaran WHERE id_pelanggan = ?");
    $stmt3->bind_param("i", $id);
    $stmt3->execute();

    // Hapus data pelanggan
    $stmt4 = $koneksi->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
    $stmt4->bind_param("i", $id);
    $hapusPelanggan = $stmt4->execute();

    // Aktifkan kembali foreign key check
    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=1");

    if ($hapusPelanggan) {
        $_SESSION['pesan'] = "✅ Akun dan seluruh data pelanggan berhasil dihapus.";
        $_SESSION['jenis'] = "success";
    } else {
        $_SESSION['pesan'] = "❌ Gagal menghapus akun pelanggan.";
        $_SESSION['jenis'] = "danger";
    }
} else {
    $_SESSION['pesan'] = "❌ ID pelanggan tidak valid.";
    $_SESSION['jenis'] = "danger";
}

header("Location: ../admin/pelanggan.php");
exit;
