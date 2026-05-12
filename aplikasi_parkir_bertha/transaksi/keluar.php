<?php
session_start();
include "../config/koneksi.php";

$q=mysqli_query($conn,"
SELECT t.*, k.plat_nomor
FROM tb_transaksi t
JOIN tb_kendaraan k 
ON t.id_kendaraan = k.id_kendaraan
WHERE t.status='masuk'
");
?>

<table border="1" cellpadding="10">
<tr>
<th>No</th>
<th>No Polisi</th>
<th>Waktu Masuk</th>
<th>Aksi</th>
</tr>

<?php 
$no=1;
while($d=mysqli_fetch_assoc($q)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['plat_nomor']; ?></td>
<td><?= $d['waktu_masuk']; ?></td>

<td>
<a href="proses_keluar.php?id=<?=$d['id_parkir']?>" 
class="btn btn-danger">
Keluar
</a>
</td>

</tr>

<?php } ?>
</table>