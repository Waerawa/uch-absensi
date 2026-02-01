<?php 
session_start();
include '../config/koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_ruangan WHERE id_ruangan='$id'"));

if(isset($_POST['update'])){
    $nama = $_POST['nama_ruangan'];
    $kap = $_POST['kapasitas'];
    mysqli_query($koneksi, "UPDATE tb_ruangan SET nama_ruangan='$nama', kapasitas='$kap' WHERE id_ruangan='$id'");
    header("location:data_ruangan.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f5f5f7; display:flex; justify-content:center; align-items:center; height:100vh;} .card-form{background:white; padding:30px; border-radius:20px; width:100%; max-width:400px; box-shadow:0 10px 30px rgba(0,0,0,0.05);}</style>
</head>
<body>
    <div class="card-form">
        <h4 class="fw-bold mb-4">Edit Ruangan</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small text-secondary fw-bold">NAMA RUANGAN</label>
                <input type="text" name="nama_ruangan" value="<?= $data['nama_ruangan']; ?>" class="form-control rounded-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="form-label small text-secondary fw-bold">KAPASITAS</label>
                <input type="number" name="kapasitas" value="<?= $data['kapasitas']; ?>" class="form-control rounded-3 py-2" required>
            </div>
            <div class="d-flex gap-2">
                <a href="data_ruangan.php" class="btn btn-light rounded-pill px-4">Batal</a>
                <button type="submit" name="update" class="btn btn-primary rounded-pill px-4 flex-grow-1">Update</button>
            </div>
        </form>
    </div>
</body>
</html>