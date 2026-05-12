<?php
session_start(); // ⭐ WAJIB
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

mysqli_query($conn,"
INSERT INTO tb_transaksi
(id_kendaraan,waktu_masuk,status,id_user,id_area)
VALUES
(
'".$_POST['kendaraan']."',
NOW(),
'masuk',
'".$_SESSION['id_user']."',
'".$_POST['area']."'
)
");

header("Location:index.php");
exit;
}
?>

<form method="POST">

<select name="kendaraan" required>
<?php
$k=mysqli_query($conn,"SELECT * FROM tb_kendaraan");
while($d=mysqli_fetch_assoc($k)){
echo "<option value='".$d['id_kendaraan']."'>".$d['plat_nomor']."</option>";
}
?>
</select>

<select name="area" required>
<?php
$a=mysqli_query($conn,"SELECT * FROM tb_area_parkir");
while($d=mysqli_fetch_assoc($a)){
echo "<option value='".$d['id_area']."'>".$d['nama_area']."</option>";
}
?>
</select>

<br><br>
<button name="simpan">Kendaraan Masuk</button>

</form>