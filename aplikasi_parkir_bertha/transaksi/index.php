<?php
session_start();
include "../config/koneksi.php";

/* =====================
CEK LOGIN
===================== */
if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

/* =====================
CEK ROLE PETUGAS
===================== */
if($_SESSION['role'] != 'petugas'){
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Petugas</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Segoe UI';
    background:#f4f6f9;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    width:220px;
    height:100%;
    background:linear-gradient(#3f6db5,#2c4c7c);
    color:white;
    padding-top:20px;
}

.logo{
    text-align:center;
    margin-bottom:30px;
}

.logo img{
    width:70px;
    height:70px;
    border-radius:50%;
    background:white;
    padding:5px;
}

.logo h3{
    margin-top:10px;
    font-size:20px;
}

.menu a{
    display:block;
    padding:12px 20px;
    color:white;
    text-decoration:none;
    transition:0.3s;
}

.menu a:hover{
    background:rgba(255,255,255,.2);
}

/* MAIN */
.main{
    margin-left:220px;
}

/* TOPBAR */
.topbar{
    background:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 5px rgba(0,0,0,.1);
}

.logout{
    background:#e74c3c;
    color:white;
    padding:6px 12px;
    text-decoration:none;
    border-radius:5px;
}

.logout:hover{
    background:#c0392b;
    color:white;
}

/* CONTENT */
.content{
    padding:20px;
    display:flex;
    gap:20px;
}

/* CARD */
.card{
    flex:1;
    padding:20px;
    border-radius:10px;
    color:white;
    box-shadow:0 4px 10px rgba(0,0,0,.2);
}

.masuk{
    background:#27ae60;
}

.keluar{
    background:#f1c40f;
    color:black;
}

.btn-menu{
    margin-top:15px;
    display:block;
    background:white;
    color:black;
    padding:10px;
    text-align:center;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold;
}

.btn-menu:hover{
    background:#ecf0f1;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <img src="../logo.png">
        <h3>Aplikasi Parkir</h3>
    </div>

    <div class="menu">

        <a href="#">
            <i class="fa fa-home"></i>
            Dashboard
        </a>

        <a href="../transaksi/masuk.php">
            <i class="fa fa-sign-in-alt"></i>
            Parkir Masuk
        </a>

        <a href="../transaksi/keluar.php">
            <i class="fa fa-sign-out-alt"></i>
            Parkir Keluar
        </a>

    </div>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <h3>Dashboard Petugas</h3>

        <div>
            <?= $_SESSION['nama_lengkap']; ?> (Petugas)

            <a class="logout" href="../logout.php">
                Logout
            </a>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- PARKIR MASUK -->
        <div class="card masuk">

            <h3>
                <i class="fa fa-car"></i>
                Parkir Masuk
            </h3>

            <a href="../transaksi/masuk.php" class="btn-menu">
                Input Masuk
            </a>

        </div>

        <!-- PARKIR KELUAR -->
        <div class="card keluar">

            <h3>
                <i class="fa fa-car"></i>
                Parkir Keluar
            </h3>

            <a href="../transaksi/keluar.php" class="btn-menu">
                Proses Keluar
            </a>

        </div>

    </div>

</div>

</body>
</html>