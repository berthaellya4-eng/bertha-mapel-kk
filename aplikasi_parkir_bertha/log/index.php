<?php
include "../config/koneksi.php";
include "../auth/cek_login.php";
include "../auth/role.php";

/* hanya admin & owner boleh lihat log */
role('owner');
$data = mysqli_query($conn,"
SELECT tb_log_aktivitas.*, tb_user.nama_lengkap
FROM tb_log_aktivitas
LEFT JOIN tb_user 
ON tb_log_aktivitas.id_user = tb_user.id_user
ORDER BY waktu_aktivitas DESC
");
?>

<h2>Log Aktivitas Sistem</h2>

<table border="1" cellpadding="10">
<tr>
<th>No</th>
<th>User</th>
<th>Aktivitas</th>
<th>Waktu</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama_lengkap']; ?></td>
<td><?= $d['aktivitas']; ?></td>
<td><?= $d['waktu_aktivitas']; ?></td>
</tr>

<?php } ?>

</table>