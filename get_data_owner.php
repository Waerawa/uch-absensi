<?php 
include 'config/koneksi.php';
$tgl_ini = date('Y-m-d');

// --- A. DATA STATISTIK ---
// 1. Total Pengunjung (Visit) Hari Ini
$q_visit = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_pengunjung WHERE tanggal='$tgl_ini' AND jenis='Visit'");
$d_visit = mysqli_fetch_assoc($q_visit);
$total_visit = $d_visit['total'];

// 2. Data Ruangan (Untuk Statistik Think Tank, dll)
$q_ruang = mysqli_query($koneksi, "SELECT * FROM tb_ruangan");


// --- B. DATA TABEL ---
// 1. Tabel Kiri: Khusus VISIT (10 Terakhir)
$sql_kiri = "SELECT * FROM tb_pengunjung 
             WHERE tanggal='$tgl_ini' AND jenis='Visit' 
             ORDER BY waktu_masuk DESC LIMIT 10";
$q_kiri = mysqli_query($koneksi, $sql_kiri);

// 2. Tabel Kanan: Khusus PRESENT (10 Terakhir)
// Join dengan tb_ruangan biar muncul nama ruangannya
$sql_kanan = "SELECT p.*, r.nama_ruangan 
              FROM tb_pengunjung p 
              LEFT JOIN tb_ruangan r ON p.id_ruangan = r.id_ruangan
              WHERE p.tanggal='$tgl_ini' AND p.jenis='Present' 
              ORDER BY p.waktu_masuk DESC LIMIT 10";
$q_kanan = mysqli_query($koneksi, $sql_kanan);
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 5px solid #34c759;">
            <div>
                <div class="stat-label">Total Visitor</div>
                <div class="text-secondary small" style="font-size:10px;">Non-Booking</div>
            </div>
            <div class="stat-num text-success"><?= $total_visit; ?></div>
        </div>
    </div>

    <?php while($r = mysqli_fetch_array($q_ruang)): ?>
    <div class="col-md-3">
        <div class="stat-card">
            <div>
                <div class="stat-label"><?= $r['nama_ruangan']; ?></div>
                <div class="text-secondary small" style="font-size:10px;">Kapasitas: <?= $r['kapasitas']; ?></div>
            </div>
            <div class="stat-num text-primary"><?= $r['terisi']; ?></div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div class="row g-4">
    
    <div class="col-md-6">
        <div class="panel-title"><i class="bi bi-people-fill me-2"></i>Daftar Pengunjung (Visit)</div>
        <div class="card-table">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="20%">Jam</th>
                        <th width="50%">Nama Lengkap</th>
                        <th width="30%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($q_kiri) == 0): ?>
                        <tr><td colspan="3" class="text-center text-secondary py-5">Belum ada visitor.</td></tr>
                    <?php endif; ?>

                    <?php while($kiri = mysqli_fetch_array($q_kiri)): ?>
                    <tr class="animate-blink">
                        <td class="text-secondary"><?= date('H:i', strtotime($kiri['waktu_masuk'])); ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($kiri['nama_lengkap']); ?></td>
                        <td><span class="text-visit">VISIT</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel-title text-primary"><i class="bi bi-building-fill-check me-2"></i>Daftar Kehadiran (Present)</div>
        <div class="card-table">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="15%">Jam</th>
                        <th width="40%">Nama Lengkap</th>
                        <th width="45%">Ruangan / Prodi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($q_kanan) == 0): ?>
                        <tr><td colspan="3" class="text-center text-secondary py-5">Belum ada yang hadir.</td></tr>
                    <?php endif; ?>

                    <?php while($kanan = mysqli_fetch_array($q_kanan)): ?>
                    <tr class="animate-blink">
                        <td class="text-secondary"><?= date('H:i', strtotime($kanan['waktu_masuk'])); ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($kanan['nama_lengkap']); ?></td>
                        <td>
                            <div class="badge-room mb-1"><?= $kanan['nama_ruangan']; ?></div>
                            <div class="small text-secondary"><?= $kanan['prodi']; ?></div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>