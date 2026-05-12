<?php
include "../config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM tb_user WHERE id_user='$id'");

header("location:index.php");
?>