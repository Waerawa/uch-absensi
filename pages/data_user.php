<?php 
session_start();
include '../config/koneksi.php';

// Hanya Admin yang boleh akses
if($_SESSION['role'] != 'admin'){ header("location:dashboard.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>body{background:#f5f5f7;}</style>
</head>
<body class="p-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Manajemen User</h3>
            <a href="tambah_user.php" class="btn btn-dark rounded-pill px-4">Tambah User Baru</a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role (Hak Akses)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no=1;
                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_user");
                    while($d=mysqli_fetch_array($sql)): 
                    ?>
                    <tr>
                        <td class="ps-4"><?= $no++; ?></td>
                        <td><?= $d['nama_lengkap']; ?></td>
                        <td><?= $d['username']; ?></td>
                        <td>
                            <?php if($d['role']=='admin'): ?>
                                <span class="badge bg-black">Admin</span>
                            <?php elseif($d['role']=='owner'): ?>
                                <span class="badge bg-primary">Owner TV</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Dosen</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="hapus_user.php?id=<?= $d['id_user']; ?>" class="btn btn-sm btn-danger rounded-pill" onclick="return confirm('Hapus user ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3"><a href="dashboard.php" class="text-decoration-none text-secondary">Kembali ke Dashboard</a></div>
    </div>
</body>
</html>