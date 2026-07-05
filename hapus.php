<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "koneksi.php";

// Mengecek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query SQL untuk menghapus data berdasarkan ID
    $sql = "DELETE FROM catatan WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        // Jika berhasil, kembali ke dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    // Jika tidak ada ID di URL, kembalikan ke dashboard
    header("Location: dashboard.php");
    exit();
}
?>