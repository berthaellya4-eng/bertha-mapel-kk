<div class="sidebar">

<h3>Aplikasi Parkir</h3>

<a href="../dashboard/index.php">Dashboard</a>

<?php if($_SESSION['role']=="admin"){ ?>
<a href="../user/index.php">User</a>
<?php } ?>

<?php if($_SESSION['role']=="petugas"){ ?>
<a href="../transaksi/index.php">Transaksi</a>
<?php } ?>

<?php if($_SESSION['role']=="owner"){ ?>
<a href="../laporan/index.php">Laporan</a>
<?php } ?>

<a href="../logout.php">Logout</a>

</div>

<style>
.sidebar{
width:220px;
height:100vh;
background:#2c5aa0;
color:white;
position:fixed;
padding:20px;
}

.sidebar a{
display:block;
color:white;
margin:10px 0;
text-decoration:none;
}

.content{
margin-left:240px;
padding:20px;
}
</style>