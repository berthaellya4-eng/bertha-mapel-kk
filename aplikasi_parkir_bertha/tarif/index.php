<?php
include "../config/koneksi.php";
include "../auth/cek_login.php";

$data = mysqli_query($conn,"SELECT * FROM tb_tarif");
?>

<h2>Data Tarif Parkir</h2>

<a href="tambah.php">+ Tambah Tarif</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
<th>No</th>
<th>Jenis Kendaraan</th>
<th>Tarif / Jam</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['jenis_kendaraan']; ?></td>
<td>Rp <?= number_format($d['tarif_per_jam']); ?></td>

<td>
<a href="edit.php?id=<?= $d['id_tarif']; ?>">Edit</a> |
<a href="hapus.php?id=<?= $d['id_tarif']; ?>">Hapus</a>
</td>
</tr>

<?php } ?>
</table>