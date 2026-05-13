<?php
$conn = mysqli_connect("localhost", "root", "", "aplikasi_parkir_bertha");

if (!$conn) {
    die("koneksi gagal:" . mysqli_connect_error());
}
?>