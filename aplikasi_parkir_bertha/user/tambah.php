<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$nama=$_POST['nama'];
$username=$_POST['username'];
$password=$_POST['password'];
$role=$_POST['role'];
$status=$_POST['status'];

mysqli_query($conn,"INSERT INTO tb_user
VALUES(NULL,'$nama','$username','$password','$role','$status')");

header("location:index.php");
}
?>

<h2>Tambah User</h2>

<form method="POST">

Nama<br>
<input type="text" name="nama" required><br><br>

Username<br>
<input type="text" name="username" required><br><br>

Password<br>
<input type="password" name="password" required><br><br>

Role<br>
<select name="role">
<option value="admin">Admin</option>
<option value="petugas">Petugas</option>
<option value="owner">Owner</option>
</select><br><br>

Status<br>
<select name="status">
<option value="1">Aktif</option>
<option value="0">Nonaktif</option>
</select><br><br>

<button name="simpan">Simpan</button>

</form>