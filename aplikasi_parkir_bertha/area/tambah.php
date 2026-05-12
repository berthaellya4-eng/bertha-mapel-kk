<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama_area = $_POST['nama_area'];
    $kapasitas = $_POST['kapasitas'];

    $query = mysqli_query($conn, "INSERT INTO tb_area_parkir(nama_area, kapasitas)
    VALUES('$nama_area','$kapasitas')");

    if($query){
        header("Location: index.php");
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Area</title>
</head>

<body>

<h2>Tambah Area Parkir</h2>

<form method="POST">

    <label>Nama Area</label><br>
    <input type="text" name="nama_area" required>
    <br><br>

    <label>Kapasitas</label><br>
    <input type="number" name="kapasitas" required>
    <br><br>

    <button type="submit" name="simpan">
        Simpan
    </button>

</form>

</body>
</html>