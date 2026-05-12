<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$plat = $_POST['plat'];
$jenis = $_POST['jenis'];
$warna = $_POST['warna'];
$pemilik = $_POST['pemilik'];

mysqli_query($conn,"INSERT INTO tb_kendaraan
VALUES(NULL,'$plat','$jenis','$warna','$pemilik',NULL)");

header("location:index.php");
}
?>

<h2>Tambah Kendaraan</h2>

<form method="POST">

Plat Nomor<br>
<input type="text" name="plat" required><br><br>

Jenis Kendaraan<br>
<select name="jenis">
<option value="motor">Motor</option>
<option value="mobil">Mobil</option>
</select><br><br>

Warna<br>
<input type="text" name="warna"><br><br>

Pemilik<br>
<input type="text" name="pemilik"><br><br>

<button name="simpan">Simpan</button>

</form>