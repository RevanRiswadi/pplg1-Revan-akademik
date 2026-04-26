<?php
include '../db.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM jurusan WHERE id_jurusan = '$id'");

header("Location: jurusan.php?pesan=hapus");
exit;
?>