<?php
/**
 * Export Laporan Pembayaran ke PDF.
 *
 * Mengambil data dari `view_laporan_pembayaran` dengan filter bulan dan tahun,
 * lalu menghasilkan file PDF dengan tampilan tabel dari file template terpisah (`template_pdf.php`).
 *
 * PHP version 7/8
 *
 * @category  Export
 * @package   listrikbayar/admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @license   https://opensource.org/licenses/MIT MIT License
 * @link      http://localhost/listrikbayar/export/export_pdf.php
 */

require '../vendor/autoload.php';

use Dompdf\Dompdf;

include '../config/koneksi.php';

// Ambil filter dari URL
$bulan = $_GET['bulan'] ?? 0;
$tahun = $_GET['tahun'] ?? 0;

// Buat query untuk laporan pembayaran
$query = "SELECT * FROM view_laporan_pembayaran WHERE 1";
if ($bulan) {
    $query .= " AND bulan = $bulan";
}
if ($tahun) {
    $query .= " AND tahun = $tahun";
}
$query .= " ORDER BY tahun DESC, bulan DESC";
$data = mysqli_query($koneksi, $query);

// Ambil isi tabel HTML dari file terpisah
ob_start();
include 'template_pdf.php'; // Harus berisi tag HTML dan tabel yang ingin dicetak
$html = ob_get_clean();

// Buat dan render PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Tampilkan PDF di browser tanpa diunduh otomatis
$dompdf->stream("laporan_pembayaran.pdf", ["Attachment" => false]);
