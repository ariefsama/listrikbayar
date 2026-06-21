<?php
/**
 * Export Laporan Pembayaran ke Excel.
 *
 * Menampilkan data dari view `view_laporan_pembayaran` berdasarkan filter bulan dan tahun,
 * lalu menghasilkan file Excel (.xlsx) yang dapat diunduh oleh pengguna.
 *
 * PHP version 7/8
 *
 * @file
 * @category  Export
 * @package   listrikbayar/admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @license   https://opensource.org/licenses/MIT MIT License
 * @link      http://localhost/listrikbayar/export/export_excel.php
 */

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

include '../config/koneksi.php';

// Ambil parameter bulan dan tahun dari URL
$bulan = $_GET['bulan'] ?? 0;
$tahun = $_GET['tahun'] ?? 0;

// Bangun query berdasarkan filter
$query = "SELECT * FROM view_laporan_pembayaran WHERE 1";
if ($bulan) $query .= " AND bulan = $bulan";
if ($tahun) $query .= " AND tahun = $tahun";
$query .= " ORDER BY tahun DESC, bulan DESC";

$data = mysqli_query($koneksi, $query);

// Inisialisasi Spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Laporan Pembayaran");

// Header kolom
$sheet->fromArray([
    'No', 'Nama', 'KWH', 'Bulan', 'Tahun', 'Daya', 'Meter', 'Total', 'Admin', 'Tanggal', 'Petugas'
], null, 'A1');

// Isi data baris demi baris
$rowNum = 2;
$no = 1;
while ($row = mysqli_fetch_assoc($data)) {
    $sheet->fromArray([
        $no++,
        $row['nama_pelanggan'],
        $row['nomor_kwh'],
        $row['bulan'],
        $row['tahun'],
        $row['daya_listrik'],
        $row['jumlah_meter'],
        $row['total_bayar'],
        $row['biaya_admin'],
        $row['tanggal_pembayaran'],
        $row['nama_admin'],
    ], null, 'A' . $rowNum++);
}

// Output sebagai file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="laporan_pembayaran.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
