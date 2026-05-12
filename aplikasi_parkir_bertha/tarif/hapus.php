<?php
include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM tb_tarif WHERE id_tarif='$id'");

header("location:index.php");
?>