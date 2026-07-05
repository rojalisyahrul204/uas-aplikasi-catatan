<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include "koneksi.php";

// Menangkap ID user dari URL
$id = $_GET['id'];

// Mengambil data lama dari database
$sql_select = "SELECT * FROM user WHERE id = '$id'";
$result = $conn->query($sql_select);
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_baru = $_POST['username'];
    $password_baru = $_POST['password'];

    // Logika percabangan: Cek apakah user mengisi password baru
    if (empty($password_baru)) {
        // Jika password kosong, update username saja
        $sql_update = "UPDATE user SET username='$username_baru' WHERE id='$id'";
    } else {
        // Jika password diisi, update username DAN password (enkripsi MD5 lagi)
        $password_md5 = md5($password_baru);
        $sql_update = "UPDATE user SET username='$username_baru', password='$password_md5' WHERE id='$id'";
    }

    if ($conn->query($sql_update) === TRUE) {
        header("Location: user.php"); // Kembali ke halaman Kelola User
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
    <title>Edit User - Aplikasi Catatan</title>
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
                <h4 class="fw-bold mb-4">Edit User</h4>

                <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti password...">
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="user.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Batal</a>
                        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>