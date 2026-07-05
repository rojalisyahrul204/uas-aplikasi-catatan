<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include "koneksi.php";

// Menangkap ID dari URL
$id = $_GET['id'];

// Mengambil data lama dari database untuk ditampilkan di form
$sql_select = "SELECT * FROM catatan WHERE id = '$id'";
$result = $conn->query($sql_select);
$data = $result->fetch_assoc();

// Logika ketika tombol "Simpan Perubahan" ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    // Query SQL untuk mengubah data (Update)
    $sql_update = "UPDATE catatan SET judul='$judul', isi='$isi', tanggal='$tanggal' WHERE id='$id'";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: dashboard.php");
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan - Aplikasi Catatan</title>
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
                <h4 class="fw-bold mb-4">Edit Catatan</h4>

                <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required value="<?php echo $data['tanggal']; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Catatan</label>
                        <input type="text" name="judul" class="form-control" required value="<?php echo htmlspecialchars($data['judul']); ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Isi Catatan</label>
                        <textarea name="isi" class="form-control" rows="5" required><?php echo htmlspecialchars($data['isi']); ?></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>