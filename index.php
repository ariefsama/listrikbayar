<?php
/**
 * Redirect Halaman Utama
 *
 * File ini akan langsung mengarahkan pengguna ke halaman login.
 * Umumnya digunakan sebagai halaman awal (landing page) aplikasi.
 *
 * @package   listrikbayar
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */
// Arahkan ke halaman login
// Cek keberadaan file login sebelum redirect
if (file_exists(__DIR__ . '/auth/login.php')) {
    header("Location: auth/login.php");
    exit;
} else {
    echo "Halaman login tidak ditemukan.";
    exit;
}