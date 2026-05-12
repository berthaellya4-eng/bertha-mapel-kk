<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Owner</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            text-align:center;
        }

        .box{
            width:400px;
            margin:80px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        a{
            display:block;
            margin:10px;
            padding:12px;
            background:#007bff;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        a:hover{
            background:#0056b3;
        }
    </style>
</head>

<body>

<div class="box">

<h2>Dashboard Owner</h2>

<p>Selamat datang, Owner 👑</p>

<a href="laporan/index.php">📄 Lihat Laporan Parkir</a>

<a href="laporan/export.pdf.php">📥 Export PDF</a>

<a href="logout.php">🚪 Logout</a>

</div>

</body>
</html>