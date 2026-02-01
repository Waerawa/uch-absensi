<?php 
session_start();
include '../config/koneksi.php';

// Proteksi: Hanya Admin
if($_SESSION['role'] != 'admin'){
    header("location:dashboard.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tb_pengunjung WHERE id_pengunjung = '$id'");

header("location:dashboard.php");
?>