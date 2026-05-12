<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM tb_tarif WHERE id_tarif='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

$jenis = $_POST['jenis'];
$tarif = $_POST['tarif'];

mysqli_query($conn,"UPDATE tb_tarif SET
jenis_kendaraan='$jenis',
tarif_per_jam='$tarif'
WHERE id_tarif='$id'
");

header("location:index.php");
}
?>

<h2>Edit Tarif</h2>

<form method="POST">

Jenis Kendaraan<br>
<select name="jenis">
<option value="motor" <?= $d['jenis_kendaraan']=="motor"?"selected":"" ?>>Motor</option>
<option value="mobil" <?= $d['jenis_kendaraan']=="mobil"?"selected":"" ?>>Mobil</option>
<option value="lainnya" <?= $d['jenis_kendaraan']=="lainnya"?"selected":"" ?>>Lainnya</option>
</select><br><br>

Tarif per Jam<br>
<input type="number" name="tarif"
value="<?= $d['tarif_per_jam']; ?>"><br><br>

<button name="update">Update</button>

</form>