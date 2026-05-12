<?php
include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM tb_area_parkir");

if(!$data){
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Area Parkir</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container{
            width: 90%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            color: #333;
        }

        .btn-tambah{
            display: inline-block;
            padding: 10px 15px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .btn-tambah:hover{
            background: #218838;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table th{
            background: #007bff;
            color: white;
            padding: 12px;
        }

        table td{
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover{
            background: #f1f1f1;
        }

        .btn-edit{
            background: orange;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-edit:hover{
            background: darkorange;
        }

        .btn-hapus{
            background: red;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-hapus:hover{
            background: darkred;
.top-bar{
    margin-bottom: 15px;
.btn-hapus:hover{
    background: darkred;
}

.top-bar{
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
}

.btn-logout{
    background: linear-gradient(135deg, #ff4b4b, #d60000);
    color: white;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    box-shadow: 0 4px 10px rgba(255,0,0,0.3);
    transition: 0.3s;
}

.btn-logout:hover{
    background: linear-gradient(135deg, #d60000, #a00000);
    transform: scale(1.05);
}

    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <a href="../logout.php" class="btn-logout">
            Logout
        </a>
    </div>

    <h2>Data Area Parkir</h2>

    <a href="tambah.php" class="btn-tambah">+ Tambah Area</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Area</th>
            <th>Kapasitas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($d = mysqli_fetch_array($data)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_area']; ?></td>
            <td><?= $d['kapasitas']; ?></td>

            <td>
                <a class="btn-edit" href="edit.php?id=<?= $d['id_area']; ?>">
                    Edit
                </a>

                <a class="btn-hapus"
                   href="hapus.php?id=<?= $d['id_area']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>