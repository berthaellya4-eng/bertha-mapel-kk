<?php
session_start();
include "../config/koneksi.php";
include "../auth/cek_login.php";

$data = mysqli_query($conn,"SELECT * FROM tb_kendaraan");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Kendaraan</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
margin:0;
font-family:Segoe UI;
background:#eef5ff;
}

/* CONTAINER */
.container{
width:95%;
margin:auto;
margin-top:30px;
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,.08);
}

/* HEADER */
.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.header h2{
color:#3a7bd5;
}

/* BUTTON */
.btn{
background:#5aa9ff;
color:white;
padding:10px 15px;
border-radius:8px;
text-decoration:none;
font-size:14px;
transition:.3s;
}

.btn:hover{
background:#3a7bd5;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

table th{
background:#cfe5ff;
color:#2c3e50;
padding:12px;
text-align:center;
}

table td{
padding:10px;
text-align:center;
border-bottom:1px solid #eee;
}

table tr:hover{
background:#f2f8ff;
}

/* ACTION BUTTON */
.edit{
background:#3498db;
color:white;
padding:6px 10px;
border-radius:5px;
text-decoration:none;
font-size:13px;
}

.hapus{
background:#e74c3c;
color:white;
padding:6px 10px;
border-radius:5px;
text-decoration:none;
font-size:13px;
}

.edit:hover{background:#2c80b4;}
.hapus:hover{background:#c0392b;}

</style>
</head>

<body>

<div class="container">

<div class="header">
<h2><i class="fa fa-car"></i> Data Kendaraan</h2>

<a href="tambah.php" class="btn">
<i class="fa fa-plus"></i> Tambah Kendaraan
</a>
</div>

<table>

<tr>
<th>No</th>
<th>Plat Nomor</th>
<th>Jenis</th>
<th>Warna</th>
<th>Pemilik</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['plat_nomor']; ?></td>
<td><?= $d['jenis_kendaraan']; ?></td>
<td><?= $d['warna']; ?></td>
<td><?= $d['pemilik']; ?></td>

<td>
<a class="edit" href="edit.php?id=<?= $d['id_kendaraan']; ?>">
<i class="fa fa-pen"></i> Edit
</a>

<a class="hapus" href="hapus.php?id=<?= $d['id_kendaraan']; ?>" 
onclick="return confirm('Yakin hapus data?')">
<i class="fa fa-trash"></i> Hapus
</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>