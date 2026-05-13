<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "aplikasi_parkir_bertha";

/* KONEKSI DATABASE */
$conn = mysqli_connect($host,$user,$pass,$db);

/* CEK ERROR */
if(mysqli_connect_errno()){
    die("Koneksi gagal : ".mysqli_connect_error());
}

date_default_timezone_set("Asia/Makassar");

?>