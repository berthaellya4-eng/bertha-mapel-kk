<?php
session_start();
include "../config/koneksi.php";

/* ===============================
   CEK LOGIN
================================ */
if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

/* ===============================
   CEK ROLE ADMIN
================================ */
if($_SESSION['role'] != 'admin'){
    echo "<script>
        alert('Halaman hanya untuk ADMIN');
        window.location='../login.php';
    </script>";
    exit;
}

/* ===============================
   DATA DASHBOARD
================================ */

/* TOTAL KENDARAAN */
$q1 = mysqli_query($conn,"SELECT * FROM tb_kendaraan");
$total_kendaraan = $q1 ? mysqli_num_rows($q1) : 0;

/* PARKIR MASUK */
$q2 = mysqli_query($conn,"SELECT * FROM tb_transaksi WHERE status='masuk'");
$parkir_masuk = $q2 ? mysqli_num_rows($q2) : 0;

/* PARKIR KELUAR */
$q3 = mysqli_query($conn,"SELECT * FROM tb_transaksi WHERE status='keluar'");
$parkir_keluar = $q3 ? mysqli_num_rows($q3) : 0;

/* TOTAL PENDAPATAN */
$q4 = mysqli_query($conn,"
    SELECT SUM(biaya_total) AS total 
    FROM tb_transaksi 
    WHERE status='keluar'
");

$data = $q4 ? mysqli_fetch_assoc($q4) : null;
$total_uang = $data['total'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
margin:0;
font-family:Segoe UI;
background:#ecf3fb;
}

/* SIDEBAR */
.sidebar{
position:fixed;
width:230px;
height:100%;
background:linear-gradient(#4a7bd6,#3558a5);
color:white;
padding-top:20px;
}

.logo{
text-align:center;
margin-bottom:20px;
}

.menu a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
}

.menu a:hover{
background:rgba(255,255,255,.2);
}

/* MAIN */
.main{
margin-left:230px;
}

/* TOPBAR */
.topbar{
background:white;
padding:15px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 6px rgba(0,0,0,.1);
}

/* CONTENT */
.content{
padding:25px;
}

/* CARDS */
.cards{
display:flex;
gap:20px;
flex-wrap:wrap;
}

.card{
flex:1;
min-width:220px;
padding:20px;
color:white;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,.15);
}

.blue{background:#4a7bd6;}
.yellow{background:#f1c40f;}
.red{background:#e74c3c;}
.green{background:#2ecc71;}

.logout{
background:#e74c3c;
color:white;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
<img src="../logo.png" width="70">
<h3>Aplikasi Parkir</h3>
</div>

<div class="menu">
<a href="index.php"><i class="fa fa-home"></i> Dashboard</a>
<a href="../user/index.php"><i class="fa fa-users"></i> User</a>
<a href="../kendaraan/index.php"><i class="fa fa-car"></i> Kendaraan</a>
<a href="../area/index.php"><i class="fa fa-road"></i> Area Parkir</a>
<a href="../log/index.php"><i class="fa fa-history"></i> Log Aktivitas</a>
</div>

</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
<h3>Dashboard Admin</h3>

<div>
<?= $_SESSION['nama_lengkap']; ?> (<?= $_SESSION['role']; ?>)
<a class="logout" href="../logout.php">Logout</a>
</div>
</div>

<div class="content">

<div class="cards">

<div class="card blue">
<h3>Total Kendaraan</h3>
<h2><?= $total_kendaraan ?></h2>
</div>

<div class="card yellow">
<h3>Parkir Masuk</h3>
<h2><?= $parkir_masuk ?></h2>
</div>

<div class="card red">
<h3>Parkir Keluar</h3>
<h2><?= $parkir_keluar ?></h2>
</div>

<div class="card green">
<h3>Total Pendapatan</h3>
<h2>Rp <?= number_format($total_uang,0,',','.') ?></h2>
</div>

</div>

</div>

</div>

</body>
</html>