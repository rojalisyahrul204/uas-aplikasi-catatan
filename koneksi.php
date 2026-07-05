<?php
// Deklarasi variabel untuk koneksi ke database lokal (XAMPP)
$host = "localhost";
$user = "root";       // Username bawaan XAMPP
$pass = "";           // Password bawaan XAMPP (kosong)
$db   = "db_catatan"; // Nama database yang kita buat di Langkah 2

// Membuat koneksi menggunakan mysqli
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil atau gagal
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>