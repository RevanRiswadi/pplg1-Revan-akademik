<?php
include '../db.php';
 
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas = '$id'");
 
header("Location: kelas.php?pesan=hapus");
exit; 
?>