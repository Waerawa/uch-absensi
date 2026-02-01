<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "db_uch_absensi"; // Sesuai nama database baru

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Error: " . mysqli_connect_error());
}
?>