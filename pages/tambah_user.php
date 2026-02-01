<?php 
include '../config/koneksi.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $user = $_POST['username'];
    $pass = md5($_POST['password']); // Password di-enkripsi MD5
    $role = $_POST['role'];

    mysqli_query($koneksi, "INSERT INTO tb_user (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', '$role')");
    header("location:data_user.php");
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">
    <div class="card p-4 rounded-4 shadow-sm" style="width:400px">
        <h4 class="fw-bold mb-3">Tambah User</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">NAMA LENGKAP</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">USERNAME</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">PASSWORD</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">ROLE (HAK AKSES)</label>
                <select name="role" class="form-select">
                    <option value="dosen">Dosen</option>
                    <option value="owner">Owner (Tampilan TV)</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" name="simpan" class="btn btn-dark w-100 rounded-pill">Simpan User</button>
            <a href="data_user.php" class="btn btn-link w-100 mt-2 text-decoration-none text-secondary">Batal</a>
        </form>
    </div>
</body>
</html>