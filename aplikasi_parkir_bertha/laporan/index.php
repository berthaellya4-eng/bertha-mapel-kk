<?php
session_start();
include "../config/koneksi.php";

/* ======================
CEK LOGIN
====================== */
if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

/* ======================
CEK ROLE OWNER
====================== */
if($_SESSION['role'] != "owner"){
    echo "<h3>Akses Ditolak!</h3>";
    exit;
}

/* ======================
TOTAL PENDAPATAN
====================== */
$query = mysqli_query($conn,
"SELECT SUM(biaya_total) AS total 
FROM tb_transaksi
WHERE status='keluar'");

$data = mysqli_fetch_assoc($query);
$total = $data['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Owner</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    height:100vh;
    background:linear-gradient(#4e73df,#224abe);
    position:fixed;
    color:white;
    padding:20px;
}

.sidebar h2{
    margin-bottom:25px;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    margin:12px 0;
    padding:10px;
    border-radius:5px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

/* CONTENT */
.content{
    margin-left:260px;
    padding:20px;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.button{
    background:#0d6efd;
    color:white;
    padding:12px;
    border:none;
    border-radius:5px;
    width:100%;
    cursor:pointer;
    font-size:16px;
}

.button:hover{
    background:#0b5ed7;
}

.logout{
    background:red;
    padding:8px 15px;
    color:white;
    text-decoration:none;
    border-radius:20px;
    float:right;
    transition:0.3s;
}

.logout:hover{
    background:darkred;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>Aplikasi Parkir</h2>

    <a href="index.php">Dashboard</a>
    <a href="export_excel.php">Export Excel</a>
    <a href="export_pdf.php">Export PDF</a>

</div>

<!-- CONTENT -->
<div class="content">

<h3>
Selamat datang owner
<b><?= $_SESSION['nama_lengkap']; ?></b>

<a class="logout" href="../logout.php">
    Logout
</a>
</h3>

<br><br>

<div class="card">

    <h4>Total Pendapatan</h4>

    <h1 style="color:green">
        Rp <?= number_format($total,0,',','.'); ?>
    </h1>

    <br>

    <button class="button"
        onclick="location.href='export_excel.php'">
        Lihat Laporan
    </button>

</div>

</div>

</body>
</html>