<?php 
session_start();
include '../config/koneksi.php';

// Proteksi: Hanya Admin
if($_SESSION['role'] != 'admin'){
    header("location:dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ruangan - UCH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --apple-gray: #f5f5f7; --apple-text: #1d1d1f; --apple-blue: #0071e3; }
        body { background-color: var(--apple-gray); font-family: -apple-system, BlinkMacSystemFont, sans-serif; color: var(--apple-text); }
        
        .nav-dashboard { background: rgba(255,255,255,0.8); backdrop-filter: blur(20px); border-bottom: 1px solid #d2d2d7; position: sticky; top: 0; z-index: 100; }
        .nav-link { color: #86868b; font-size: 13px; font-weight: 500; margin-left: 20px; transition: 0.2s; }
        .nav-link:hover, .nav-link.active { color: var(--apple-blue); }

        .card-apple { background: #fff; border-radius: 20px; border: 1px solid rgba(0,0,0,0.02); box-shadow: 0 4px 20px rgba(0,0,0,0.02); overflow: hidden; }
        .btn-add { background: var(--apple-text); color: white; border-radius: 50px; padding: 10px 20px; font-size: 13px; font-weight: 600; text-decoration: none; border: none; }
        .btn-add:hover { background: #333; color: white; }

        .table-apple th { font-size: 12px; font-weight: 600; color: #86868b; text-transform: uppercase; padding: 15px 25px; border-bottom: 1px solid #e5e5e5; background: #f9f9f9; border-top:none; }
        .table-apple td { padding: 20px 25px; vertical-align: middle; border-bottom: 1px solid #f2f2f2; font-size: 15px; }
        
        .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none; transition: 0.2s; margin-left: 5px; }
        .btn-edit { background: #eef7ff; color: #0071e3; }
        .btn-hapus { background: #fff2f2; color: #ff3b30; }
        .btn-edit:hover { background: #0071e3; color: white; }
        .btn-hapus:hover { background: #ff3b30; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg nav-dashboard py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-apple me-2"></i>UCH Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Overview</a></li>
                    <li class="nav-item"><a class="nav-link active" href="data_ruangan.php">Ruangan</a></li>
                    <li class="nav-item ms-3">
                        <a href="../logout.php" class="btn btn-sm btn-dark rounded-pill px-3">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Daftar Ruangan</h2>
                <p class="text-secondary mb-0">Atur nama dan kapasitas ruangan UCH.</p>
            </div>
            <a href="tambah_ruangan.php" class="btn-add"><i class="bi bi-plus-lg me-2"></i>Tambah Ruangan</a>
        </div>

        <div class="card-apple">
            <table class="table table-apple mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ruangan</th>
                        <th>Kapasitas Max</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_ruangan ORDER BY nama_ruangan ASC");
                    while($data = mysqli_fetch_array($sql)):
                    ?>
                    <tr>
                        <td class="text-secondary ps-4"><?= $no++; ?></td>
                        <td class="fw-bold"><?= $data['nama_ruangan']; ?></td>
                        <td><?= $data['kapasitas']; ?> Orang</td>
                        <td class="text-end pe-4">
                            <a href="edit_ruangan.php?id=<?= $data['id_ruangan']; ?>" class="action-btn btn-edit"><i class="bi bi-pencil-fill" style="font-size: 12px;"></i></a>
                            <a href="hapus_ruangan.php?id=<?= $data['id_ruangan']; ?>" class="action-btn btn-hapus" onclick="return confirm('Hapus ruangan ini?')"><i class="bi bi-trash-fill" style="font-size: 12px;"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>