<?php
/**
 * Konfigurasi Koneksi Database
 *
 * File ini digunakan untuk menginisialisasi koneksi ke database MySQL 
 * menggunakan ekstensi `mysqli`. Jika koneksi gagal, akan menampilkan pesan error.
 *
 * @package   listrikbayar\config
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
// Inisialisasi variabel koneksi ke database
$host = 'localhost';        // Alamat database (biasanya localhost)
$user = 'root';             // Username database (default: root)
$pass = '';                 // Password database (default: kosong di XAMPP)
$db   = 'listrikbayar';     // Nama database yang digunakan

// Fungsi untuk menghubungkan ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Jika koneksi gagal, tampilkan pesan error
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>