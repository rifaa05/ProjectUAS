<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include '../config/koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM laporan ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    font-family: Poppins;
    background:
    linear-gradient(rgba(255,255,255,0.85),
    rgba(255,255,255,0.85)),
    url('../img/bg_admin.png');

    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 100vh;
}

/* SIDEBAR */

.sidebar{
    width: 270px;
    height: 100vh;
    background: linear-gradient(180deg,#1E3A8A,#2563EB);
    position: fixed;
    padding-top: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.sidebar h3{
    color: white;
    text-align: center;
    margin-bottom: 40px;
    font-weight: bold;
}

.sidebar a{
    display: block;
    color: white;
    text-decoration: none;
    padding: 15px 30px;
    margin: 10px 15px;
    border-radius: 15px;
    transition: 0.3s;
    background: rgba(255,255,255,0.1);
}

.sidebar a:hover{
    background: white;
    color: #1E3A8A;
    transform: translateX(5px);
}

.sidebar a.active{
    background: white;
    color: #1E3A8A;
    font-weight: bold;
}

/* CONTENT */

.content{
    margin-left: 270px;
    padding: 40px;
}

.title{
    font-size: 35px;
    font-weight: bold;
    color: #1E3A8A;
}

/* TABLE */

.table-box{
    background: rgba(255,255,255,0.95);
    border-radius: 25px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.table{
    vertical-align: middle;
}

.table thead{
    background: #2563EB;
    color: white;
}

.table thead th{
    padding: 18px;
    border: none;
}

.table tbody tr{
    transition: 0.3s;
}

.table tbody tr:hover{
    background: #EFF6FF;
}

.table td{
    padding: 18px;
}

.table img{
    border-radius: 15px;
    object-fit: cover;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.badge{
    padding: 10px 15px;
    border-radius: 10px;
    font-size: 14px;
}

.btn{
    border-radius: 10px;
    padding: 8px 14px;
    font-weight: 500;
}

/* RESPONSIVE */

@media(max-width:768px){

.sidebar{
    width: 100%;
    height: auto;
    position: relative;
}

.content{
    margin-left: 0;
    padding: 20px;
}

}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h3>
🚮 EcoClean
</h3>

<a href="dashboard.php">

<i class="bi bi-grid-fill"></i>
Dashboard

</a>

<a href="laporan.php" class="active">

<i class="bi bi-clipboard-data-fill"></i>
Data Laporan

</a>

<a href="grafik.php">

<i class="bi bi-bar-chart-fill"></i>
Grafik

</a>

<a href="../index.php">

<i class="bi bi-house-fill"></i>
Kembali Website

</a>

<a href="logout.php">

<i class="bi bi-box-arrow-right"></i>
Logout

</a>

</div>

<!-- CONTENT -->

<div class="content">

<h1 class="title mb-4">
Data Laporan Sampah
</h1>

<div class="table-box">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>Foto</th>
<th>Nama</th>
<th>Deskripsi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td>

<?php
$foto = !empty($d['foto']) ? $d['foto'] : 'default.png';
?>

<img src="../img/<?= $foto ?>"
width="120"
height="90"
class="img-fluid">

</td>

<td>
<?= $d['nama'] ?>
</td>

<td>
<?= substr($d['deskripsi'],0,60) ?>...
</td>

<td>

<?php

if($d['status']=="Menunggu"){

echo "<span class='badge bg-danger'>
Menunggu
</span>";

}

elseif($d['status']=="Diproses"){

echo "<span class='badge bg-warning text-dark'>
Diproses
</span>";

}

else{

echo "<span class='badge bg-success'>
Selesai
</span>";

}

?>

</td>

<td>

<a href="proses_status.php?id=<?= $d['id'] ?>&status=Diproses"
class="btn btn-warning btn-sm">

Diproses

</a>

<a href="proses_status.php?id=<?= $d['id'] ?>&status=Selesai"
class="btn btn-success btn-sm">

Selesai

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>