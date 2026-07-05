<?php
// Memulai session dan proteksi halaman
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Memanggil jembatan koneksi ke database
include "koneksi.php";

// Logika ketika tombol "Simpan Catatan" ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data yang diketik user di form
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    // Query SQL untuk menyimpan data (Create)
    $sql = "INSERT INTO catatan (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')";

    // Eksekusi query dan cek apakah berhasil
    if ($conn->query($sql) === TRUE) {
        // Jika sukses, langsung kembalikan user ke halaman dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        // Jika gagal, tampilkan pesan error
        $error = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Catatan - Aplikasi Catatan</title>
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
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Tambah Catatan Baru</h4>

                <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Catatan</label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul catatan..." required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Isi Catatan</label>
                        <textarea name="isi" class="form-control" rows="5" placeholder="Ketik isi catatan di sini..." required></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan Catatan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>