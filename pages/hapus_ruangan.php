<?php 
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if($_SESSION['role'] == 'admin'){
    $id = $_GET['id'];
    // Hapus ruangan
    mysqli_query($koneksi, "DELETE FROM tb_ruangan WHERE id_ruangan = '$id'");
    
    // Opsional: Hapus juga data pengunjung yang terkait ruangan ini agar tidak error
    mysqli_query($koneksi, "DELETE FROM tb_pengunjung WHERE id_ruangan = '$id'");
}

header("location:data_ruangan.php");
?>