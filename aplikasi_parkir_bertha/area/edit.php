<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM tb_area_parkir WHERE id_area='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama_area = $_POST['nama_area'];
    $kapasitas = $_POST['kapasitas'];

    mysqli_query($conn, "UPDATE tb_area_parkir 
    SET 
    nama_area='$nama_area',
    kapasitas='$kapasitas'
    WHERE id_area='$id'");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Area</title>
</head>

<body>

<h2>Edit Area Parkir</h2>

<form method="POST">

    <label>Nama Area</label><br>
    <input type="text" name="nama_area"
    value="<?= $d['nama_area']; ?>" required>
    <br><br>

    <label>Kapasitas</label><br>
    <input type="number" name="kapasitas"
    value="<?= $d['kapasitas']; ?>" required>
    <br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>

</body>
</html>