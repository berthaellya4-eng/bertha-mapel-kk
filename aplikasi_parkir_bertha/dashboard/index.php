<?php
session_start();
include "../config/koneksi.php";

/* CEK LOGIN */
if(!isset($_SESSION['id_user'])){
    header("Location: ../index.php");
    exit;
}

/* CEK ROLE ADMIN */
if($_SESSION['role'] != "admin"){
    echo "<script>
        alert('Akses hanya untuk ADMIN');
        window.location='../index.php';
    </script>";
    exit;
}

/* DATA DASHBOARD */
$total_kendaraan = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tb_kendaraan"));

$parkir_masuk = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tb_transaksi WHERE status='masuk'"));

$parkir_keluar = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tb_transaksi WHERE status='keluar'"));

$q = mysqli_query($conn,"SELECT SUM(biaya_total) as total FROM tb_transaksi WHERE status='keluar'");
$data = mysqli_fetch_assoc($q);
$total_uang = $data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Parkir App</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#f1f1f1;
        }

        .sidebar{
            width:220px;
            height:100vh;
            position:fixed;
            background: linear-gradient(180deg,#2b5dab,#1d3f73);
            color:white;
            padding-top:20px;
        }

        .sidebar .logo{
            text-align:center;
            margin-bottom:30px;
        }

        .sidebar .logo img{
            width:60px;
            height:60px;
            border-radius:50%;
            background:white;
            padding:5px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:12px 20px;
            font-size:14px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.1);
        }

        .content{
            margin-left:220px;
        }

        .topbar{
            background:white;
            padding:15px 25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }

        .dashboard-content{
            padding:20px;
        }

        .card-box{
            border-radius:8px;
            padding:15px;
            color:white;
            box-shadow:0 3px 8px rgba(0,0,0,0.1);
        }

        .bg-blue{
            background:#0d6efd;
        }

        .bg-yellow{
            background:#ffc107;
            color:black;
        }

        .bg-red{
            background:#dc3545;
        }

        .bg-green{
            background:#198754;
        }

        .card-box h3{
            margin:0;
            font-size:24px;
            font-weight:bold;
        }

        .card-box p{
            margin:0 0 10px;
            font-size:13px;
        }

    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <img src="../logo.png">
        <h6 class="mt-2">Aplikasi Parkir</h6>
    </div>

    <a href="#">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="#">
        <i class="bi bi-people"></i>
        User
    </a>

    <a href="#">
        <i class="bi bi-car-front"></i>
        Kendaraan
    </a>

    <a href="#">
        <i class="bi bi-ticket"></i>
        Tarif Parkir
    </a>

    <a href="#">
        <i class="bi bi-building"></i>
        Area Parkir
    </a>

    <a href="#">
        <i class="bi bi-clock-history"></i>
        Log Aktivitas
    </a>

</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">

        <h5>Dashboard</h5>

        <div>
            Hi, <?= $_SESSION['nama']; ?>

            <a href="../logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>

    </div>

    <!-- DASHBOARD -->
    <div class="dashboard-content">

        <div class="row">

            <div class="col-md-3 mb-3">

                <div class="card-box bg-blue">
                    <p>Total Kendaraan</p>
                    <h3><?= $total_kendaraan ?></h3>
                </div>

            </div>

            <div class="col-md-3 mb-3">

                <div class="card-box bg-yellow">
                    <p>Parkir Masuk</p>
                    <h3><?= $parkir_masuk ?></h3>
                </div>

            </div>

            <div class="col-md-3 mb-3">

                <div class="card-box bg-red">
                    <p>Parkir Keluar</p>
                    <h3><?= $parkir_keluar ?></h3>
                </div>

            </div>

            <div class="col-md-3 mb-3">

                <div class="card-box bg-green">
                    <p>Pendapatan</p>
                    <h3>
                        Rp <?= number_format($total_uang,0,',','.') ?>
                    </h3>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>