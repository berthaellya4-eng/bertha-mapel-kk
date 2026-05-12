<?php
include "../config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_fetch_array(
mysqli_query($conn,"SELECT * FROM tb_user WHERE id_user='$id'")
);

if(isset($_POST['update'])){

$nama=$_POST['nama'];
$username=$_POST['username'];
$password=$_POST['password'];
$role=$_POST['role'];
$status=$_POST['status'];

mysqli_query($conn,"UPDATE tb_user SET
nama_lengkap='$nama',
username='$username',
password='$password',
role='$role',
status_aktif='$status'
WHERE id_user='$id'
");

header("location:index.php");
}
?>

<h2>Edit User</h2>

<form method="POST">

Nama<br>
<input type="text" name="nama" value="<?= $data['nama_lengkap']?>" required><br><br>

Username<br>
<input type="text" name="username" value="<?= $data['username']?>" required><br><br>

Password<br>
<input type="text" name="password" value="<?= $data['password']?>" required><br><br>

Role<br>
<select name="role">
<option <?= $data['role']=="admin"?"selected":""?> value="admin">Admin</option>
<option <?= $data['role']=="petugas"?"selected":""?> value="petugas">Petugas</option>
<option <?= $data['role']=="owner"?"selected":""?> value="owner">Owner</option>
</select><br><br>

Status<br>
<select name="status">
<option <?= $data['status_aktif']==1?"selected":""?> value="1">Aktif</option>
<option <?= $data['status_aktif']==0?"selected":""?> value="0">Nonaktif</option>
</select><br><br>

<button name="update">Update</button>

</form>