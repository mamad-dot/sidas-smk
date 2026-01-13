<?php
/*
 * File Konfigurasi Database
 * 
 * Harap sesuaikan variabel di bawah ini dengan konfigurasi
 * server database Anda.
 */

$db_host = 'localhost';     // Server database, biasanya 'localhost'
$db_user = 'root';          // Username database
$db_pass = '';              // Password database (kosongkan jika tidak ada)
$db_name = 'sidas_smk';     // Nama database

// Membuat koneksi ke database
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Mengatur charset ke utf8mb4 untuk mendukung karakter yang lebih luas
$conn->set_charset("utf8mb4");

?>