<?php
include "../config/koneksi.php";

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Parkir.xls");

$data = mysqli_query($conn,"
SELECT tb_transaksi.*, 
tb_kendaraan.plat_nomor,
tb_area_parkir.nama_area
FROM tb_transaksi
JOIN tb_kendaraan 
ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
JOIN tb_area_parkir
ON tb_transaksi.id_area = tb_area_parkir.id_area
");
?>

<h3>Laporan Parkir</h3>

<table border="1">

<tr>
<th>No</th>
<th>Plat</th>
<th>Area</th>
<th>Masuk</th>
<th>Keluar</th>
<th>Durasi</th>
<th>Biaya</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['plat_nomor']; ?></td>
<td><?= $d['nama_area']; ?></td>
<td><?= $d['waktu_masuk']; ?></td>
<td><?= $d['waktu_keluar']; ?></td>
<td><?= $d['durasi_jam']; ?></td>
<td><?= $d['biaya_total']; ?></td>
</tr>

<?php } ?>

</table>