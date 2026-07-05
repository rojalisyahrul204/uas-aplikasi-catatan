<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Catatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-journal-bookmark-fill"></i> Aplikasi Catatan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Kelola Catatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user.php">Kelola User</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-light me-3">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>
                    <a href="logout.php" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-body">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold m-0">Daftar Catatan</h4>
                    <a href="tambah.php" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Catatan
                    </a>
                </div>

                <div class="mb-3">
                    <input type="text" id="inputPencarian" class="form-control" placeholder="Cari judul atau isi catatan di sini secara cepat...">
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Tanggal</th>
                                <th width="20%">Judul Catatan</th>
                                <th>Isi Catatan</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelCatatan">
                            <?php
                            $sql = "SELECT * FROM catatan ORDER BY id DESC";
                            $result = $conn->query($sql);
                            $no = 1;

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='text-center'>" . $no++ . "</td>";
                                    echo "<td class='text-center'>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                                    echo "<td>" . nl2br(htmlspecialchars($row['isi'])) . "</td>";
                                    echo "<td class='text-center'>
                                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning mb-1'>
                                                <i class='bi bi-pencil-square'></i> Edit
                                            </a>
                                            <a href='hapus.php?id=" . $row['id'] . "' class='btn btn-sm btn-danger mb-1' onclick='return confirm(\"Yakin ingin menghapus catatan ini?\")'>
                                                <i class='bi bi-trash'></i> Hapus
                                            </a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted fst-italic'>Belum ada catatan. Silakan tambah catatan baru.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function(){
            // Ketika ada huruf yang diketik di dalam input pencarian
            $("#inputPencarian").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                // Saring (filter) baris pada tabel berdasarkan teks yang diketik
                $("#tabelCatatan tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
</body>
</html>