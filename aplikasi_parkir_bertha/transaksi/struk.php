<?php
include "../config/koneksi.php";

$id=$_GET['id'];

$d=mysqli_fetch_array(mysqli_query($conn,"
SELECT tb_transaksi.*, tb_kendaraan.plat_nomor
FROM tb_transaksi
JOIN tb_kendaraan ON tb_kendaraan.id_kendaraan=tb_transaksi.id_kendaraan
WHERE id_parkir='$id'
"));
?>

<h2>STRUK PARKIR</h2>

Plat : <?= $d['plat_nomor'] ?><br>
Masuk : <?= $d['waktu_masuk'] ?><br>
Keluar : <?= $d['waktu_keluar'] ?><br>
Durasi : <?= $d['durasi_jam'] ?> Jam<br>
Total : Rp <?= number_format($d['biaya_total']) ?><br><br>

<button onclick="window.print()">Cetak</button>