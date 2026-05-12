<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM tb_area_parkir 
WHERE id_area='$id'");

if($query){
    header("Location: index.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>