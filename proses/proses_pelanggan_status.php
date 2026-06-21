<?php
/**
 * Proses Ubah Status Akun Pelanggan (Aktif / Nonaktif)
 *
 * Script ini digunakan untuk mengubah status akun pelanggan menjadi 'aktif' atau 'nonaktif'
 * berdasarkan parameter `id` dan `aksi` yang dikirim melalui metode GET.
 *
 * @package   listrikbayar\proses
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.1
 */

include '../config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if ($id > 0 && in_array($aksi, ['aktif', 'nonaktif'])) {
    $stmt = $koneksi->prepare("UPDATE pelanggan SET status = ? WHERE id_pelanggan = ?");
    $stmt->bind_param("si", $aksi, $id);
    $stmt->execute();
}

header("Location: ../admin/pelanggan.php");
exit;
