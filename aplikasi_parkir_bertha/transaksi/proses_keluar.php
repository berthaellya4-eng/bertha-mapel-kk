<?php
session_start();
include "../config/koneksi.php";

/* CEK ID */
if(!isset($_GET['id'])){
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

/* AMBIL DATA TRANSAKSI */
$data = mysqli_query($conn,"
SELECT t.*, k.jenis_kendaraan
FROM tb_transaksi t
JOIN tb_kendaraan k 
ON t.id_kendaraan = k.id_kendaraan
WHERE t.id_parkir='$id'
") or die(mysqli_error($conn));

if(mysqli_num_rows($data)==0){
    die("Data tidak ada");
}

$d = mysqli_fetch_assoc($data);

/* HITUNG DURASI */
$masuk  = strtotime($d['waktu_masuk']);
$keluar = time();

$jam = ceil(($keluar-$masuk)/3600);

if($jam <= 0){
    $jam = 1;
}

/* TARIF */
if(strtolower($d['jenis_kendaraan'])=="motor"){
    $tarif = 2000;
}else{
    $tarif = 5000;
}

$total = $jam * $tarif;

/* UPDATE */
mysqli_query($conn,"
UPDATE tb_transaksi SET
waktu_keluar = NOW(),
durasi_jam   ='$jam',
status       ='keluar',
total_bayar  ='$total'
WHERE id_parkir='$id'
") or die(mysqli_error($conn));

header("Location:index.php");
exit;
?>