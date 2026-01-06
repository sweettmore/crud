<?php
include "koneksi.php";
$id = $_GET['id'];
mysqli_query($kon, "DELETE FROM peserta WHERE id_peserta=$id");
header("Location: index.php");
?>