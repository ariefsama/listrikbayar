<?php
/**
 * Proses Tambah Data Penggunaan Listrik
 *
 * Menerima input data penggunaan listrik dari form admin,
 * menghitung jumlah meter, lalu menyimpan ke tabel `penggunaan`.
 * Data tagihan akan otomatis dibuat oleh trigger di database.
 *
 * @package   listrikbayar\proses
 * @version   1.2
 */

include '../config/koneksi.php';
session_start(); // Untuk notifikasi dan simpan input sebelumnya

// Ambil data dari form
$id     = $_POST['id_pelanggan'] ?? '';
$bulan  = $_POST['bulan'] ?? '';
$tahun  = $_POST['tahun'] ?? '';
$awal   = $_POST['meter_awal'] ?? '';
$akhir  = $_POST['meter_akhir'] ?? '';

// Simpan input sebelumnya ke session (kecuali meter akhir)
$_SESSION['old'] = [
    'id_pelanggan' => $id,
    'bulan'        => $bulan,
    'tahun'        => $tahun,
    'meter_awal'   => $awal
];

// Validasi input kosong
if (empty($id) || empty($bulan) || empty($tahun) || $awal === '' || $akhir === '') {
    $_SESSION['pesan'] = "Semua field harus diisi.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../admin/penggunaan.php");
    exit;
}

// Konversi ke integer untuk validasi logika
$awal  = (int) $awal;
$akhir = (int) $akhir;

// Validasi logika meter
if ($akhir < $awal) {
    $_SESSION['pesan'] = "Meter akhir tidak boleh lebih kecil dari meter awal.";
    $_SESSION['jenis'] = "danger";
    header("Location: ../admin/penggunaan.php");
    exit;
}

// Cek apakah kombinasi id_pelanggan, bulan, dan tahun sudah ada
$cek = $koneksi->prepare("SELECT id_penggunaan FROM penggunaan WHERE id_pelanggan = ? AND bulan = ? AND tahun = ?");
$cek->bind_param("iss", $id, $bulan, $tahun);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    $_SESSION['pesan'] = "Data penggunaan untuk bulan dan tahun ini sudah ada.";
    $_SESSION['jenis'] = "warning";
    header("Location: ../admin/penggunaan.php");
    exit;
}
$cek->close();

// Simpan ke database menggunakan prepared statement
$query = "INSERT INTO penggunaan (id_pelanggan, bulan, tahun, meter_awal, meter_akhir) 
          VALUES (?, ?, ?, ?, ?)";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("issii", $id, $bulan, $tahun, $awal, $akhir);

if ($stmt->execute()) {
    $_SESSION['pesan'] = "Data penggunaan berhasil ditambahkan.";
    $_SESSION['jenis'] = "success";
    unset($_SESSION['old']); // Hapus input lama karena sudah berhasil disimpan
} else {
    $_SESSION['pesan'] = "Gagal menambahkan data penggunaan.";
    $_SESSION['jenis'] = "danger";
}

$stmt->close();
$koneksi->close();

// Redirect kembali ke form
header("Location: ../admin/penggunaan.php");
exit;
