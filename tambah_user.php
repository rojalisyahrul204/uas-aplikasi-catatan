<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_baru = $_POST['username'];
    // Sesuai materi, password wajib dienkripsi MD5 sebelum masuk database
    $password_baru = md5($_POST['password']); 

    $sql = "INSERT INTO user (username, password) VALUES ('$username_baru', '$password_baru')";

    if ($conn->query($sql) === TRUE) {
        header("Location: user.php"); // Arahkan kembali ke halaman Kelola User
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User - Aplikasi Catatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-journal-bookmark-fill"></i> Aplikasi Catatan
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Tambah User Baru</h4>

                <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username baru..." required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="user.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>