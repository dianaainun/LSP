<?php
include 'koneksi.php';

// fungsi tampil data
function tampilSiswa($koneksi) {
    $query = "SELECT * FROM siswa ORDER BY id DESC";
    return mysqli_query($koneksi, $query);
}

$result = tampilSiswa($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Siswa - SMKN 1 Probolinggo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            overflow-x: hidden;
            background: linear-gradient(-45deg, #3b0a0a, #5b0f0f, #7f1d1d, #991b1b);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            position: relative;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.9;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /*  TAMPILAN DASBOARD */
        .navbar {
            background: #b91c1c !important;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            animation: fadeIn 1s ease;
            position: relative;
            z-index: 2;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header {
            background: linear-gradient(135deg, #b91c1c, #dc2626);
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
            padding: 18px 25px;
        }

        .btn-tambah {
            background: white;
            color: #b91c1c;
            border-radius: 30px;
            padding: 8px 18px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-tambah:hover {
            background: #991b1b;
            color: white;
            transform: scale(1.05);
        }

        table {
            border-radius: 12px;
            overflow: hidden;
        }
        thead {
            background: #fee2e2;
            color: #991b1b;
        }
        tbody tr {
            transition: all 0.2s ease;
        }
        tbody tr:hover {
            background: #fef2f2;
            transform: scale(1.01);
        }

        .btn-action {
            border-radius: 8px;
            padding: 6px 10px;
            transition: all 0.3s ease;
        }
        .btn-warning {
            background: #facc15 !important;
            border: none;
            color: #78350f;
        }
        .btn-warning:hover {
            background: #eab308 !important;
            transform: scale(1.1);
        }
        .btn-danger:hover {
            transform: scale(1.1);
            background: #991b1b !important;
        }

        .search-box input {
            border-radius: 25px;
            padding: 10px 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        .search-box input:focus {
            border-color: #b91c1c;
            box-shadow: 0 0 10px rgba(185, 28, 28, 0.3);
        }

        .alert {
            border-radius: 12px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
  <div class="container-fluid">
    
    <a class="navbar-brand p-0 m-0" href="#">
      <img src="logosmk.png" alt="Logo Sekolah" width="45" class="me-2 rounded">SMKN 1 PROBOLINGGO</a>
  </div>
</nav>

<div class="container mt-5 position-relative" style="z-index:2;">
    <?php
    if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];
        $alertClass = '';
        $text = '';

        if ($msg == 'added') {
            $alertClass = 'success';
            $text = '<i class="fa-solid fa-check-circle"></i> Data siswa berhasil <b>ditambahkan</b>!';
        } elseif ($msg == 'updated') {
            $alertClass = 'warning';
            $text = '<i class="fa-solid fa-pen-to-square"></i> Data siswa berhasil <b>diedit</b>!';
        } elseif ($msg == 'deleted') {
            $alertClass = 'danger';
            $text = '<i class="fa-solid fa-trash"></i> Data siswa berhasil <b>dihapus</b>!';
        }

        if ($text) {
            echo "
            <div class='alert alert-$alertClass alert-dismissible fade show mt-3 shadow-sm' role='alert'>
                $text
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        }
    }
    ?>

    <div class="card shadow-lg">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fa-solid fa-users me-2"></i>Data Siswa</h4>
            <a href="tambah.php" class="btn btn-tambah"><i class="fa-solid fa-plus"></i> Tambah Siswa</a>
        </div>

        <div class="card-body bg-white">
            <form class="search-box d-flex mb-4" action="search.php" method="get">
                <input class="form-control me-2" type="text" name="keyword" placeholder="Cari nama atau NIS..." required>
                <button class="btn btn-outline-danger" type="submit"><i class="fa fa-search"></i> Cari</button>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle shadow-sm">
                    <thead>
                        <tr class="text-center">
                            <th>ID</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Kelas</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr class='text-center'>
                                    <td>{$no}</td>
                                    <td>{$row['nis']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['jurusan']}</td>
                                    <td>{$row['kelas']}</td>
                                    <td>{$row['email']}</td>
                                    <td>
                                        <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-action'><i class='fa fa-pen'></i></a>
                                        <a href='hapus.php?id={$row['id']}' class='btn btn-danger btn-action' onclick='return confirm(\"Yakin hapus data ini?\")'><i class='fa fa-trash'></i></a>
                                    </td>
                                </tr>";
                              $no++;
                              }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada data siswa</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>
