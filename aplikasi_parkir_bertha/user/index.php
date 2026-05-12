<?php
session_start();
include "../config/koneksi.php";

/* ======================
CEK LOGIN
====================== */
if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

/* ======================
AMBIL DATA USER
====================== */
$data = mysqli_query($conn,"SELECT * FROM tb_user");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#eef4ff;
        }

        /* HEADER */
        .header{
            background:linear-gradient(135deg,#6ea8fe,#4f8cff);
            color:white;
            padding:20px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .header h2{
            font-size:28px;
        }

        .logout{
            background:#ff6b6b;
            color:white;
            text-decoration:none;
            padding:10px 18px;
            border-radius:30px;
            transition:0.3s;
            font-weight:bold;
        }

        .logout:hover{
            background:#e25555;
            transform:scale(1.05);
        }

        /* CONTAINER */
        .container{
            width:95%;
            margin:30px auto;
        }

        /* CARD */
        .card{
            background:white;
            border-radius:15px;
            padding:25px;
            box-shadow:0 3px 12px rgba(0,0,0,0.1);
        }

        .top-action{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .top-action h3{
            color:#333;
        }

        .btn-tambah{
            background:#5fa8d3;
            color:white;
            text-decoration:none;
            padding:10px 18px;
            border-radius:8px;
            transition:0.3s;
            font-weight:bold;
        }

        .btn-tambah:hover{
            background:#4c97c4;
        }

        /* TABLE */
        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:10px;
        }

        table th{
            background:#6ea8fe;
            color:white;
            padding:14px;
            text-align:center;
        }

        table td{
            padding:12px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }

        table tr:hover{
            background:#e8f1ff;
        }

        /* BADGE */
        .badge-admin{
            background:#5b9cff;
            color:white;
            padding:5px 10px;
            border-radius:20px;
            font-size:13px;
        }

        .badge-owner{
            background:#6f42c1;
            color:white;
            padding:5px 10px;
            border-radius:20px;
            font-size:13px;
        }

        .badge-petugas{
            background:#198754;
            color:white;
            padding:5px 10px;
            border-radius:20px;
            font-size:13px;
        }

        /* BUTTON */
        .btn-edit{
            background:#ffb347;
            color:white;
            text-decoration:none;
            padding:7px 12px;
            border-radius:6px;
            margin-right:5px;
        }

        .btn-edit:hover{
            background:#f4a261;
        }

        .btn-hapus{
            background:#ff6b6b;
            color:white;
            text-decoration:none;
            padding:7px 12px;
            border-radius:6px;
        }

        .btn-hapus:hover{
            background:#e25555;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h2>Manajemen User</h2>

    <a href="../logout.php" class="logout">
        Logout
    </a>
</div>

<!-- CONTAINER -->
<div class="container">

    <div class="card">

        <div class="top-action">
            <h3>Data Pengguna Sistem</h3>

            <a href="tambah.php" class="btn-tambah">
                + Tambah User
            </a>
        </div>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while($d = mysqli_fetch_array($data)){
            ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['nama_lengkap']; ?></td>
                <td><?= $d['username']; ?></td>

                <td>
                    <?php
                    if($d['role'] == 'admin'){
                        echo "<span class='badge-admin'>Admin</span>";
                    }elseif($d['role'] == 'owner'){
                        echo "<span class='badge-owner'>Owner</span>";
                    }else{
                        echo "<span class='badge-petugas'>Petugas</span>";
                    }
                    ?>
                </td>

                <td>
    Aktif
</td>

                <td>
                    <a class="btn-edit"
                    href="edit.php?id=<?= $d['id_user']; ?>">
                        Edit
                    </a>

                    <a class="btn-hapus"
                    href="hapus.php?id=<?= $d['id_user']; ?>"
                    onclick="return confirm('Yakin ingin menghapus user ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
```
