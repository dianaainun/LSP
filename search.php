<?php
require 'koneksi.php';
$keyword = trim($_GET['keyword'] ?? '');

$stmt = mysqli_prepare($koneksi, "SELECT * FROM siswa WHERE nama LIKE CONCAT('%',?,'%') OR nis LIKE CONCAT('%',?,'%') ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - SMKN 1 Probolinggo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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

        /* Navbar */
        .navbar {
            background: #b91c1c !important;
            transition: all 0.4s ease;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header {
            background: linear-gradient(135deg, #b91c1c, #dc2626);
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 18px 25px;
        }

        /* Tabel */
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

        /* Tombol Aksi */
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

        /* Tombol kembali */
        .btn-back {
            border-radius: 30px;
            padding: 10px 25px;
            color: #b91c1c;
            border-color: #b91c1c;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background-color: #b91c1c;
            color: white;
            transform: scale(1.05);
        }

        /* Badge jurusan */
        .badge-jurusan {
            background: #e0f2fe;
            color: #075985;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 10px;
        }

        /* Tidak ada hasil */
        .no-result {
            text-align: center;
            color: #6b7280;
            font-weight: 500;
            padding: 40px 0;
        }
    </style>
</head>

<body>


<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
  <div class="container">
    <img src="logosmk.png" alt="Logo Sekolah" width="45" class="me-2 rounded">
    <a class="navbar-brand" href="index.php">SMKN 1 PROBOLINGGO</a>
  </div>
</nav>

<div class="container my-5">
    <div class="card shadow-lg">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fa-solid fa-magnifying-glass me-2"></i> Hasil Pencarian</h5>
            <span class="fw-semibold text-white">Kata kunci: “<?= htmlspecialchars($keyword) ?>”</span>
        </div>

        <div class="card-body bg-white">
            <?php if (mysqli_num_rows($res) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle shadow-sm">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Kelas</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($r = mysqli_fetch_assoc($res)): ?>
                                <tr class="text-center">
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($r['nis']) ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($r['nama']) ?></td>
                                    <td><span class="badge-jurusan"><?= htmlspecialchars($r['jurusan']) ?></span></td>
                                    <td><?= htmlspecialchars($r['kelas']) ?></td>
                                    <td><?= htmlspecialchars($r['email']) ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm btn-action"><i class="fa fa-pen"></i></a>
                                        <a href="hapus.php?id=<?= $r['id'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Yakin hapus data ini?')"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-result">
                    <i class="fa-solid fa-circle-exclamation fa-2x mb-3 text-danger"></i>
                    <p>Data dengan kata kunci <b>"<?= htmlspecialchars($keyword) ?>"</b> tidak ditemukan.</p>
                </div>
            <?php endif; ?>

            <div class="mt-4 text-center">
                <a href="index.php" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
