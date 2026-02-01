<?php 
session_start();
include '../config/koneksi.php';

// 1. Cek Login & Role
if(!isset($_SESSION['id_user'])){
    header("location:../login_staff.php");
    exit;
}

$role = $_SESSION['role']; // 'admin' atau 'dosen'
$nama_user = $_SESSION['nama'];

// 2. Filter Tanggal (Default Hari Ini)
$tgl = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');

// 3. Query Statistik Harian
$total_visit = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_pengunjung WHERE tanggal='$tgl' AND jenis='Visit'"));
$total_present = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_pengunjung WHERE tanggal='$tgl' AND jenis='Present'"));
$total_all = $total_visit + $total_present;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard UCH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --apple-gray: #f5f5f7; --apple-text: #1d1d1f; --apple-blue: #0071e3; }
        body { background-color: var(--apple-gray); font-family: -apple-system, BlinkMacSystemFont, sans-serif; color: var(--apple-text); }
        
        /* --- CSS ANTI TITIK (FIX) --- */
        ul, li { list-style: none !important; padding: 0; margin: 0; }
        .navbar-nav { gap: 10px; } /* Jarak antar menu */

        /* Navbar Putih Bersih */
        .nav-dashboard { background: rgba(255,255,255,0.8); backdrop-filter: blur(20px); border-bottom: 1px solid #d2d2d7; position: sticky; top: 0; z-index: 100; }
        .nav-link { color: #86868b; font-size: 13px; font-weight: 500; transition: 0.2s; }
        .nav-link:hover, .nav-link.active { color: var(--apple-blue); }
        
        /* Kartu Statistik */
        .stat-card { background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); height: 100%; border: 1px solid rgba(0,0,0,0.02); }
        .stat-label { font-size: 13px; color: #86868b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 36px; font-weight: 700; margin-top: 5px; color: var(--apple-text); }
        
        /* Tabel Apple Style */
        .table-card { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.02); margin-top: 30px; }
        .table-apple { margin-bottom: 0; width: 100%; }
        .table-apple thead { background: #f9f9f9; }
        .table-apple th { font-size: 12px; font-weight: 600; color: #86868b; text-transform: uppercase; padding: 15px 25px; border-bottom: 1px solid #e5e5e5; border-top: none; }
        .table-apple td { padding: 20px 25px; vertical-align: middle; border-bottom: 1px solid #f2f2f2; font-size: 15px; }
        .table-apple tr:last-child td { border-bottom: none; }
        
        /* Filter Input */
        .apple-date { border: 1px solid #d2d2d7; border-radius: 10px; padding: 8px 15px; font-size: 14px; background: #fff; color: #1d1d1f; outline: none; }
        
        /* Badges */
        .badge-status { padding: 6px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .bg-visit { background: #eafbf0; color: #34c759; }
        .bg-present { background: #eef7ff; color: #0071e3; }
        
        .btn-delete { background: #fff2f2; color: #ff3b30; border: none; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .btn-delete:hover { background: #ff3b30; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg nav-dashboard py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-apple me-2"></i>UCH Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">Overview</a></li>
                    
                    <?php if($role == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="data_ruangan.php">Ruangan</a></li>
                        <li class="nav-item"><a class="nav-link" href="data_user.php">Users</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-3 ps-3 border-start">
                        <span class="text-secondary small me-2">Halo, <?= $nama_user; ?></span>
                        <a href="../logout.php" class="btn btn-sm btn-dark rounded-pill px-3">Logout</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <div class="container py-5">
        
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">Activity Report</h2>
                <p class="text-secondary mb-0">Ringkasan aktivitas UCH.</p>
            </div>
            
            <form method="GET" class="d-flex gap-2 align-items-center">
                <span class="small fw-bold text-secondary">FILTER:</span>
                <input type="date" name="tgl" class="apple-date" value="<?= $tgl; ?>" onchange="this.form.submit()">
            </form>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label">Total Traffic</div>
                    <div class="stat-value"><?= number_format($total_all); ?></div>
                    <div class="text-secondary small mt-2">Pengunjung hari ini</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label text-success">Mampir (Visit)</div>
                    <div class="stat-value" style="color:#34c759"><?= number_format($total_visit); ?></div>
                    <div class="text-secondary small mt-2">Tamu tanpa booking</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-label text-primary">Hadir (Present)</div>
                    <div class="stat-value" style="color:#0071e3"><?= number_format($total_present); ?></div>
                    <div class="text-secondary small mt-2">Kegiatan akademik/booking</div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-apple">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Nama Pengunjung</th>
                            <th>Tipe</th>
                            <th>Detail Lokasi</th>
                            <th>Keperluan / Prodi</th>
                            <?php if($role == 'admin'): ?>
                            <th class="text-end">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Query Data
                        $sql = "SELECT p.*, r.nama_ruangan 
                                FROM tb_pengunjung p 
                                LEFT JOIN tb_ruangan r ON p.id_ruangan = r.id_ruangan 
                                WHERE p.tanggal = '$tgl' 
                                ORDER BY p.waktu_masuk DESC";
                        
                        $query = mysqli_query($koneksi, $sql);
                        
                        if(mysqli_num_rows($query) == 0){
                            echo "<tr><td colspan='6' class='text-center py-5 text-secondary'>Tidak ada data pada tanggal ini.</td></tr>";
                        }

                        while($row = mysqli_fetch_array($query)):
                        ?>
                        <tr>
                            <td class="text-secondary"><?= date('H:i', strtotime($row['waktu_masuk'])); ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td>
                                <?php if($row['jenis'] == 'Visit'): ?>
                                    <span class="badge-status bg-visit">VISIT</span>
                                <?php else: ?>
                                    <span class="badge-status bg-present">PRESENT</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['jenis'] == 'Visit'): ?>
                                    <span class="text-muted small">Area Lobi / Umum</span>
                                <?php else: ?>
                                    <div class="text-dark fw-medium"><?= $row['nama_ruangan']; ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary">
                                <?php if($row['prodi']): ?>
                                    <?= $row['prodi']; ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            
                            <?php if($role == 'admin'): ?>
                            <td class="text-end">
                                <a href="hapus_pengunjung.php?id=<?= $row['id_pengunjung']; ?>" 
                                   class="btn-delete ms-auto" 
                                   onclick="return confirm('Hapus data ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>