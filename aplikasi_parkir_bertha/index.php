<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

header("Location: dashboard/index.php");
exit;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Aplikasi Parkir</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

*{
box-sizing:border-box;
font-family:Segoe UI;
}

body{
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#bfe3ff,#3aa0d8);
}

/* CARD */
.login-card{
background:#fff;
width:340px;
padding:35px;
border-radius:15px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,.2);
overflow:hidden;
}

/* LOGO */
.logo{
width:80px;
height:80px;
background:#f1f5f9;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
margin:auto;
font-size:35px;
color:#ff6b6b;
}

/* TEXT */
.subtitle{
color:gray;
font-size:14px;
margin-bottom:20px;
}

/* INPUT */
.input-group{
position:relative;
margin-bottom:15px;
}

.input-group i{
position:absolute;
left:12px;
top:13px;
color:#888;
}

input{
width:100%;
padding:12px 12px 12px 40px;
border-radius:6px;
border:1px solid #ddd;
}

/* BUTTON */
button{
width:100%;
padding:12px;
background:#2f80ed;
border:none;
color:white;
border-radius:7px;
cursor:pointer;
}

button:hover{
background:#1c6dd0;
}

.error{
color:red;
margin-bottom:10px;
}

.footer{
margin-top:15px;
font-size:12px;
color:#888;
}

</style>
</head>

<body>

<div class="login-card">

<div class="logo">
<i class="fa-solid fa-square-parking"></i>
</div>

<h2>Aplikasi Parkir</h2>
<p class="subtitle">Silahkan Login</p>

<?php if($error!=""){ ?>
<div class="error"><?= $error ?></div>
<?php } ?>

<form method="POST">

<div class="input-group">
<i class="fa fa-user"></i>
<input type="text" name="username" placeholder="Username" required>
</div>

<div class="input-group">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<button name="login">
<i class="fa fa-right-to-bracket"></i> Login
</button>

</form>

<div class="footer">
Akun dibuat oleh Admin<br>
© 2026 Aplikasi Parkir
</div>

</div>

</body>
</html>