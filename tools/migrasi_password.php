<?php
/**
 * Migrasi Password MD5 ke password_hash() untuk semua admin dan pelanggan
 *
 * File ini akan mencari data user dan pelanggan dengan password MD5 (panjang 32 karakter),
 * lalu menggantinya dengan password baru yang sudah dienkripsi menggunakan password_hash().
 *
 * @package   listrikbayar\tools
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

// Mulai koneksi
include '../config/koneksi.php';

// Password default baru (bisa diubah sesuai kebutuhan)
$passwordBaru = 'password123';
$passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$berhasilUser = 0;
$berhasilPelanggan = 0;

// ---------------------------
// Migrasi password di tabel user (admin)
$userQuery = mysqli_query($koneksi, "SELECT id_user, password FROM user");

while ($row = mysqli_fetch_assoc($userQuery)) {
    if (strlen($row['password']) === 32) { // Asumsikan MD5
        $id = $row['id_user'];
        $update = mysqli_query($koneksi, "UPDATE user SET password='$passwordHash' WHERE id_user='$id'");
        if ($update) {
            $berhasilUser++;
        }
    }
}

// ---------------------------
// Migrasi password di tabel pelanggan
$pelangganQuery = mysqli_query($koneksi, "SELECT id_pelanggan, password FROM pelanggan");

while ($row = mysqli_fetch_assoc($pelangganQuery)) {
    if (strlen($row['password']) === 32) { // Asumsikan MD5
        $id = $row['id_pelanggan'];
        $update = mysqli_query($koneksi, "UPDATE pelanggan SET password='$passwordHash' WHERE id_pelanggan='$id'");
        if ($update) {
            $berhasilPelanggan++;
        }
    }
}

// ---------------------------
// Tampilkan hasil migrasi
echo "<h3>Migrasi Password Selesai</h3>";
echo "<p>Semua password MD5 telah diganti dengan password hash dari: <strong>$passwordBaru</strong></p>";
echo "<p>User (admin) yang berhasil diupdate: <strong>$berhasilUser</strong></p>";
echo "<p>Pelanggan yang berhasil diupdate: <strong>$berhasilPelanggan</strong></p>";
?>
