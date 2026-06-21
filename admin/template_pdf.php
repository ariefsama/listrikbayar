<?php
/**
 * Template PDF Laporan Pembayaran
 *
 * File ini digunakan sebagai template HTML untuk mencetak laporan pembayaran listrik ke dalam format PDF.
 * Digunakan oleh skrip ekspor PDF dan menerima data dari query database melalui variabel `$data`.
 * Tabel ini menampilkan informasi nama pelanggan, nomor KWH, bulan dan tahun, daya, meter, total bayar, biaya admin,
 * tanggal pembayaran, dan nama petugas/admin.
 *
 * @package   listrikbayar/admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
?>
<style>
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
th, td {
    border: 1px solid #000;
    padding: 5px;
    text-align: left;
}
</style>

<h3>Laporan Pembayaran Listrik</h3>
<table>
    <thead>
        <tr>
            <th>No</th><th>Nama</th><th>KWH</th><th>Bulan</th><th>Tahun</th>
            <th>Daya</th><th>Meter</th><th>Admin</th><th>Total</th><th>Tanggal</th><th>Petugas</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_pelanggan'] ?></td>
            <td><?= $row['nomor_kwh'] ?></td>
            <td><?= $row['bulan'] ?></td>
            <td><?= $row['tahun'] ?></td>
            <td><?= $row['daya_listrik'] ?></td>
            <td><?= $row['jumlah_meter'] ?></td>
            <td>Rp<?= number_format($row['biaya_admin']) ?></td>
            <td>Rp<?= number_format($row['total_bayar']) ?></td>
            <td><?= $row['tanggal_pembayaran'] ?></td>
            <td><?= $row['nama_admin'] ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
