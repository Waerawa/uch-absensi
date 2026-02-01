<?php 
session_start();
include 'config/koneksi.php';

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); 

    $cek = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$username' AND password='$password'");
    
    if(mysqli_num_rows($cek) > 0){
        $data = mysqli_fetch_assoc($cek);
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];

        // Redirect sesuai Role
        if($data['role'] == 'owner'){
            header("location:owner_display.php"); // Ke Layar TV
        } else {
            header("location:pages/dashboard.php"); // Ke Dashboard Admin
        }
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Login - UCH</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f2f2f7; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: -apple-system, sans-serif; }
        .login-card { background: white; padding: 50px 40px; border-radius: 24px; width: 100%; max-width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .btn-apple { background: #0071e3; color: white; border-radius: 12px; padding: 15px; width: 100%; font-weight: 500; border: none; font-size: 16px; margin-top: 10px; }
        .btn-apple:hover { background: #005bb5; }
        .form-control { border-radius: 12px; padding: 15px; border: 1px solid #d2d2d7; margin-bottom: 15px; background: #fafafa; font-size: 15px; }
        .form-control:focus { background: #fff; border-color: #0071e3; box-shadow: 0 0 0 4px rgba(0,113,227,0.1); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock-fill fs-1 text-secondary"></i>
            <h3 class="fw-bold mt-3">UCH Staff.</h3>
            <p class="text-secondary small">Masuk untuk mengelola sistem.</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small text-center rounded-3 mb-3">Akun tidak ditemukan.</div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" class="form-control" placeholder="Username ID" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-apple">Sign In</button>
        </form>

        <div class="text-center mt-4">
            <a href="index.php" class="text-secondary small text-decoration-none">Batal & Kembali ke Menu</a>
        </div>
    </div>
</body>
</html>