<?php
include "koneksi.php";

function tambahLog($id_user,$aktivitas){

    global $conn;

    $waktu = date("Y-m-d H:i:s");

    mysqli_query($conn,"
        INSERT INTO tb_log_aktivitas
        VALUES(NULL,'$id_user','$aktivitas','$waktu')
    ");
}
?>