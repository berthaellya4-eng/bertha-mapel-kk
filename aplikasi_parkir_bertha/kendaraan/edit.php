<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM tb_kendaraan WHERE id_kendaraan='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

$plat = $_POST['plat'];
$jenis = $_POST['jenis'];
$warna = $_POST['warna'];
$pemilik = $_POST['pemilik'];

mysqli_query($conn,"UPDATE tb_kendaraan SET
plat_nomor='$plat',
jenis_kendaraan='$jenis',
warna='$warna',
pemilik='$pemilik'
WHERE id_kendaraan='$id'
");

header("location:index.php");
}
?>

<h2>Edit Kendaraan</h2>

<form method="POST">

Plat Nomor<br>
<input type="text" name="plat" value="<?= $d['plat_nomor']; ?>"><br><br>

Jenis Kendaraan<br>
<select name="jenis">
<option value="motor" <?= $d['jenis_kendaraan']=="motor"?"selected":"" ?>>Motor</option>
<option value="mobil" <?= $d['jenis_kendaraan']=="mobil"?"selected":"" ?>>Mobil</option>
</select><br><br>

Warna<br>
<input type="text" name="warna" value="<?= $d['warna']; ?>"><br><br>

Pemilik<br>
<input type="text" name="pemilik" value="<?= $d['pemilik']; ?>"><br><br>

<button name="update">Update</button>

</form>