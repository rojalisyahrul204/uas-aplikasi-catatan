<?php
session_start();
session_destroy(); // Menghapus seluruh session login
header("Location: index.php"); // Mengembalikan user ke halaman login
exit();
?>