<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

/* CEK LOGIN */
if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

/* FUNCTION ROLE */
function role($akses){

    if($_SESSION['role'] != $akses){

        echo "<script>
        alert('Akses ditolak!');
        window.location='../index.php';
        </script>";

        exit;
    }

}
?>