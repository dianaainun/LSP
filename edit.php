<?php
require 'koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$q = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id");
$data = mysqli_fetch_assoc($q);
if (!$data) { header('Location:index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = $_POST['nis'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';
    $kelas = $_POST['kelas'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($nis && $nama && $jurusan && $kelas && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = mysqli_prepare($koneksi, "UPDATE siswa SET nis=?, nama=?, jurusan=?, kelas=?, email=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssssi", $nis, $nama, $jurusan, $kelas, $email, $id);
        mysqli_stmt_execute($stmt);
        echo "<script>alert('Data siswa berhasil diperbarui!'); window.location='index.php';</script>";
        exit;
    } else {
        $err = 'Isi semua data dengan benar!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - SMKN 1 Probolinggo</title>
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
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
        }

        .container {
            max-width: 900px;
            position: relative;
            z-index: 3;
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

        .form-title i { margin-right: 8px; }
        label { font-weight: 500; }

        .btn-primary {
            background-color: #b91c1c;
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
        }

        .btn-primary:hover { background-color: #991b1b; }

        .btn-secondary {
            border-radius: 30px;
            padding: 10px 25px;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .row.g-3 { row-gap: 15px; }
    </style>
</head>

<body>

<div class="container">
    <div class="form-container">
        <h4 class="form-title"><i class="bi bi-pencil-square"></i> Edit Data Siswa</h4>

        <?php if (!empty($err)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">NIS</label>
                    <input type="text" class="form-control" name="nis" value="<?= htmlspecialchars($data['nis']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jurusan</label>
                    <input type="text" class="form-control" name="jurusan" value="<?= htmlspecialchars($data['jurusan']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save-fill"></i> Simpan Perubahan
                </button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
