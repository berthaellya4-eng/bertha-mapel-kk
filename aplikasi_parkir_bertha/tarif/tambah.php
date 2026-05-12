<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$jenis = $_POST['jenis'];
$tarif = $_POST['tarif'];

mysqli_query($conn,"INSERT INTO tb_tarif
VALUES(NULL,'$jenis','$tarif')");

header("location:index.php");
}
?>

<h2>Tambah Tarif Parkir</h2>

<form method="POST">

Jenis Kendaraan<br>
<select name="jenis">
<option value="motor">Motor</option>
<option value="mobil">Mobil</option>
<option value="lainnya">Lainnya</option>
</select><br><br>

Tarif per Jam<br>
<input type="number" name="tarif" required><br><br>

<button name="simpan">Simpan</button>

</form>