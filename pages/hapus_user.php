<?php 
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] == 'admin'){
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM tb_user WHERE id_user='$id'");
}
header("location:data_user.php");
?>