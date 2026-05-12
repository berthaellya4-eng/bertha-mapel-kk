<?php
session_start();
session_destroy(); // reset session lama

session_start();
include "config/koneksi.php";

/* =========================
CEK SUDAH LOGIN
========================= */
if(isset($_SESSION['login'])){

    if($_SESSION['role']=="admin"){
        header("Location: dashboard/index.php");
        exit;
    }
    elseif($_SESSION['role']=="petugas"){
        header("Location: transaksi/index.php");
        exit;
    }
    elseif($_SESSION['role']=="owner"){
        header("Location: laporan/index.php");
        exit;
    }
}

/* =========================
PROSES LOGIN
========================= */
if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,"
        SELECT * FROM tb_user
        WHERE username='$username'
        AND password='$password'
        AND status_aktif='1'
    ");

    if(mysqli_num_rows($query)>0){

        $user=mysqli_fetch_assoc($query);

        $_SESSION['login']=true;
        $_SESSION['id_user']=$user['id_user'];
        $_SESSION['nama_lengkap']=$user['nama_lengkap'];
        $_SESSION['role']=$user['role'];

        if($user['role']=="admin"){
            header("Location: dashboard/index.php");
        }
        elseif($user['role']=="petugas"){
            header("Location: transaksi/index.php");
        }
        elseif($user['role']=="owner"){
            header("Location: laporan/index.php");
        }

        exit;

    }else{
        $error="Username atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Parkir</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

*{
box-sizing:border-box;
margin:0;
padding:0;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Segoe UI;
background:linear-gradient(135deg,#bfe3ff,#3aa0d8);
}

.login-box{
background:white;
padding:45px;
width:420px;   /* diperbesar */
border-radius:15px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,.2);
}

.input-group{
position:relative;
width:100%;
margin-bottom:15px;
}

.input-group input{
width:100%;
padding:12px 12px 12px 40px;
border:1px solid #ddd;
border-radius:8px;
font-size:14px;
}

.input-group i{
position:absolute;
left:12px;
top:50%;
transform:translateY(-50%);
color:#888;
}

button{
width:100%;
padding:12px;
background:#2f80ed;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
}

.error{
color:red;
margin-bottom:10px;
}

</style>
</head>

<body>

<div class="login-box">

<img src="logo.png" width="70">

<h2>Aplikasi Parkir</h2>
<p>Silahkan Login</p>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST">

<div class="input-group">
<i class="fa fa-user"></i>
<input type="text" name="username" placeholder="Username" required>
</div>

<div class="input-group">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" name="login">Login</button>

</form>

<p>© 2026 Aplikasi Parkir by Bertha E.T</p>

</div>

</body>
</html>