<?php
session_start();
include "config/koneksi.php";

/* kalau sudah login langsung ke dashboard */
if(isset($_SESSION['id_user'])){
    
    if($_SESSION['role'] == 'admin'){
        header("Location: dashboard/index.php");
    } else if($_SESSION['role'] == 'petugas'){
        header("Location: petugas/index.php");
    }

    exit;
}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT * FROM tb_user
        WHERE username='$username'
        AND password='$password'
        AND status_aktif=1
    ");

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'admin'){

            header("Location: dashboard/index.php");

        } else if($data['role'] == 'petugas'){

            header("Location: petugas/index.php");

        }

        exit;

    } else {

        $error = "Username / Password salah!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Parkir</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        body{
            margin:0;
            padding:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg, #3a7bd5, #00d2ff);
            font-family: 'Poppins', sans-serif;
        }

        .login-card{
            width:360px;
            border:none;
            border-radius:20px;
            padding:35px 28px;
            background:white;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .logo-login{
            width:110px;
            height:110px;
            object-fit:contain;
            border-radius:50%;
            background:white;
            padding:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.15);
        }

        h3{
            font-weight:700;
            margin-top:10px;
            margin-bottom:5px;
        }

        .text-muted{
            font-size:14px;
        }

        .form-label{
            font-size:14px;
            font-weight:500;
        }

        .form-control{
            border-radius:10px;
            height:45px;
        }

        .input-group-text{
            border-radius:10px 0 0 10px;
            background:white;
        }

        .btn-login{
            border-radius:10px;
            height:45px;
            font-weight:600;
        }

        .footer-text{
            font-size:12px;
            color:#777;
            margin-top:20px;
        }

    </style>
</head>

<body>

<div class="card login-card">

    <div class="text-center mb-4">

        <img src="logo.png" class="logo-login mb-3">

        <h3>Aplikasi Parkir</h3>

        <p class="text-muted">
            Silahkan Login
        </p>

    </div>

    <?php if(isset($error)) { ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">

            <label class="form-label">Username</label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-person"></i>
                </span>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Masukkan username"
                       required>

            </div>

        </div>

        <div class="mb-3">

            <label class="form-label">Password</label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>

            </div>

        </div>

        <button type="submit"
                name="login"
                class="btn btn-primary w-100 btn-login">

            <i class="bi bi-box-arrow-in-right"></i>
            Login

        </button>

        <div class="text-center mt-3">

            <small class="text-muted">
                Akun hanya dapat dibuat oleh admin.
                Silahkan hubungi admin jika belum memiliki akun.
            </small>

        </div>

        <div class="text-center footer-text">
            © 2026 Aplikasi Parkir by Bertha E.T
        </div>

    </form>

</div>

</body>
</html>