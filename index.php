<?php
session_start();
include "koneksi.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']); 

    $sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $hasil = $conn->query($sql);

    if ($hasil->num_rows > 0) {
        $_SESSION['username'] = $username; 
        header("Location: dashboard.php"); 
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Catatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Sedikit kustomisasi tambahan agar form ke tengah */
        body { background-color: #f4f6f9; }
        .login-box { max-width: 400px; margin-top: 10vh; }
    </style>
</head>
<body>

    <div class="container login-box">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="text-center mb-4 fw-bold">Aplikasi Catatan</h3>
                
                <?php if ($error != "") { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>