<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $kelas = $_POST['kelas'];
    $email = $_POST['email'];

    $query = "INSERT INTO siswa (nis, nama, jurusan, kelas, email) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sssss", $nis, $nama, $jurusan, $kelas, $email);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data siswa berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data siswa!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa - SMKN 1 Probolinggo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: linear-gradient(-45deg, #3b0a0a, #5b0f0f, #7f1d1d, #991b1b);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            overflow: hidden;
            position: relative;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fall {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) translateX(30px);
                opacity: 0.2;
            }
        }

        .container {
            max-width: 900px;
            position: relative;
            z-index: 2;
        }

        .form-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            padding: 45px 50px;
            margin-top: 70px;
        }
        .form-title {
            color: #b91c1c;
            font-weight: 700;
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        .form-title i {
            margin-right: 8px;
        }
        label {
            font-weight: 500;
        }
        .btn-primary {
            background-color: #b91c1c;
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
        }
        .btn-primary:hover {
            background-color: #991b1b;
        }
        .btn-secondary {
            border-radius: 30px;
            padding: 10px 25px;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px;
        }
        .row.g-3 {
            row-gap: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h4 class="form-title"><i class="bi bi-person-plus-fill"></i> Tambah Data Siswa</h4>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">NIS</label>
                    <input type="text" class="form-control" name="nis" placeholder="Masukkan NIS" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama Lengkap" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jurusan</label>
                    <input type="text" class="form-control" name="jurusan" placeholder="Contoh: RPL, TKJ, AKL" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" placeholder="Contoh: XII-RPL1" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Masukkan Email Aktif" required>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="bi bi-save-fill"></i> Simpan
                </button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
