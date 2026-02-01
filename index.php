<?php 
session_start();
include 'config/koneksi.php';

// Cek parameter ruangan dari QR Code
$selected_ruang = isset($_GET['ruang']) ? $_GET['ruang'] : '';
$sukses = false;

if(isset($_POST['btn_simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis = $_POST['jenis']; // 'Visit' atau 'Present'
    
    // Default Values
    $prodi = '-';
    $id_ruangan = 'NULL'; 
    $tanggal = date('Y-m-d');

    if($jenis == 'Present'){
        $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
        $id_ruangan = $_POST['id_ruangan'];
    }

    // Logic 1x Sehari
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_pengunjung WHERE nama_lengkap='$nama' AND tanggal='$tanggal' AND jenis='$jenis'");
    
    if(mysqli_num_rows($cek) > 0){
        $error_msg = "Anda sudah check-in hari ini.";
    } else {
        $query = "INSERT INTO tb_pengunjung (nama_lengkap, prodi, id_ruangan, jenis, tanggal) 
                  VALUES ('$nama', '$prodi', $id_ruangan, '$jenis', '$tanggal')";
        if(mysqli_query($koneksi, $query)) {
            $sukses = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCH Access</title>
    <meta name="theme-color" content="#fbfbfd">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --apple-bg: #fbfbfd; --apple-blue: #0071e3; --apple-text: #1d1d1f; }
        body { background-color: var(--apple-bg); font-family: -apple-system, BlinkMacSystemFont, sans-serif; color: var(--apple-text); }
        
        /* Navbar Apple Style */
        .nav-apple {
            background: rgba(251, 251, 253, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            position: fixed; top: 0; width: 100%; z-index: 1000;
            padding: 15px 0;
        }
        .nav-brand { font-weight: 600; font-size: 18px; color: var(--apple-text); text-decoration: none; }
        .nav-link-staff { font-size: 12px; color: #86868b; text-decoration: none; transition: 0.2s; }
        .nav-link-staff:hover { color: var(--apple-blue); }

        .app-container { max-width: 500px; margin: 80px auto 0; padding: 20px; } /* Margin top agar tidak ketutup navbar */

        .option-card {
            background: #fff; border-radius: 20px; padding: 30px; cursor: pointer;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 2px solid transparent; text-align: center;
            transition: 0.2s; height: 100%;
        }
        .option-card:hover { transform: scale(1.02); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .option-card.active { border-color: var(--apple-blue); background-color: #f2f9ff; }
        .option-icon { font-size: 40px; color: var(--apple-blue); margin-bottom: 10px; }
        
        .apple-input {
            background: #fff; border: 1px solid #d2d2d7; border-radius: 12px; padding: 15px;
            width: 100%; margin-bottom: 15px; outline: none; font-size: 15px;
        }
        .apple-input:focus { border-color: var(--apple-blue); box-shadow: 0 0 0 4px rgba(0,113,227,0.1); }
        .btn-apple { background: #000; color: white; width: 100%; padding: 18px; border-radius: 50px; font-weight: 500; border: none; font-size: 16px; transition: 0.2s; }
        .btn-apple:hover { background: #333; }
        
        .hidden-form { display: none; animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes slideUp { from{transform:translateY(30px);opacity:0} to{transform:translateY(0);opacity:1} }
    </style>
</head>
<body>

    <nav class="nav-apple">
        <div class="container d-flex justify-content-between align-items-center" style="max-width: 900px;">
            <a href="index.php" class="nav-brand"><i class="bi bi-apple me-2"></i>UCH Access</a>
            <a href="login_staff.php" class="nav-link-staff">
                Staff Login <i class="bi bi-arrow-right-short"></i>
            </a>
        </div>
    </nav>

    <div class="app-container">
        
        <?php if($sukses): ?>
        <div class="text-center py-5 mb-4 animate-fade">
            <div class="mb-3" style="font-size: 60px; color: #34c759;"><i class="bi bi-check-circle-fill"></i></div>
            <h2 class="fw-bold">Checked In.</h2>
            <p class="text-secondary">Data Anda telah tercatat di sistem UCH.</p>
            <button onclick="window.location.href='index.php'" class="btn btn-link text-decoration-none">Refresh Form</button>
        </div>
        <script>document.querySelector('form').style.display = 'none';</script>
        <?php endif; ?>
        
        <?php if(isset($error_msg)): ?>
        <div class="alert alert-warning text-center border-0 small shadow-sm rounded-4 mb-4"><?= $error_msg; ?></div>
        <?php endif; ?>

        <?php if(!$sukses): ?>
        <div class="text-center mb-5">
            <h1 class="fw-bold display-6">Selamat Datang.</h1>
            <p class="text-secondary">Pilih keperluan kunjungan Anda hari ini.</p>
        </div>

        <form method="POST">
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="option-card" onclick="selectOption('Visit')" id="card-visit">
                        <div class="option-icon"><i class="bi bi-eye"></i></div>
                        <h5 class="fw-bold">Visit</h5>
                        <div class="small text-secondary">Hanya melihat</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="option-card" onclick="selectOption('Present')" id="card-present">
                        <div class="option-icon"><i class="bi bi-person-check"></i></div>
                        <h5 class="fw-bold">Present</h5>
                        <div class="small text-secondary">Hadir kegiatan</div>
                    </div>
                </div>
            </div>

            <input type="hidden" name="jenis" id="input-jenis" required>

            <div id="form-area" class="hidden-form">
                <label class="small fw-bold text-secondary ms-2 mb-1" style="font-size:11px">NAMA LENGKAP</label>
                <input type="text" name="nama" class="apple-input" placeholder="Nama Anda" required autocomplete="off">

                <div id="extra-present" style="display:none;">
                    <label class="small fw-bold text-secondary ms-2 mb-1" style="font-size:11px">PROGRAM STUDI</label>
                    <input type="text" name="prodi" id="input-prodi" class="apple-input" placeholder="Jurusan Anda">

                    <label class="small fw-bold text-secondary ms-2 mb-1" style="font-size:11px">RUANGAN</label>
                    <select name="id_ruangan" id="input-ruang" class="apple-input form-select">
                        <option value="">-- Pilih Ruangan --</option>
                        <?php 
                        $sql = mysqli_query($koneksi, "SELECT * FROM tb_ruangan");
                        while($r = mysqli_fetch_array($sql)){
                            $sel = ($selected_ruang == $r['id_ruangan']) ? 'selected' : '';
                            echo "<option value='$r[id_ruangan]' $sel>$r[nama_ruangan]</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" name="btn_simpan" class="btn-apple mt-3">Check In</button>
            </div>
        </form>
        <?php endif; ?>

    </div>

    <script>
        function selectOption(jenis) {
            document.getElementById('input-jenis').value = jenis;
            document.querySelectorAll('.option-card').forEach(el => el.classList.remove('active'));
            
            if(jenis === 'Visit') {
                document.getElementById('card-visit').classList.add('active');
                document.getElementById('extra-present').style.display = 'none';
                document.getElementById('input-prodi').required = false;
                document.getElementById('input-ruang').required = false;
            } else {
                document.getElementById('card-present').classList.add('active');
                document.getElementById('extra-present').style.display = 'block';
                document.getElementById('input-prodi').required = true;
                document.getElementById('input-ruang').required = true;
            }
            document.getElementById('form-area').style.display = 'block';
        }
    </script>
</body>
</html>