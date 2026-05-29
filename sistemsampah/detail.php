<?php
include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM laporan WHERE id='$id'");

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    font-family: Poppins;

    background:
    linear-gradient(rgba(255,255,255,0.88),
    rgba(255,255,255,0.88)),
    url('img/bg.png');

    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    min-height: 100vh;
}

.overlay{
    min-height: 100vh;
}

/* NAVBAR */

.navbar{
    padding: 15px 0;
    background: linear-gradient(90deg,#1E3A8A,#2563EB);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.navbar-brand{
    font-size: 24px;
    font-weight: bold;
    color: white !important;
}

.nav-link{
    color: white !important;
    margin-left: 12px;
    font-weight: 500;
    padding: 10px 20px !important;
    border-radius: 12px;
    transition: 0.3s ease;
    background: rgba(255,255,255,0.1);
}

.nav-link:hover{
    background: white;
    color: #1E3A8A !important;
}

/* CARD */

.detail-card{
    border: none;
    border-radius: 30px;
    overflow: hidden;
    background: rgba(255,255,255,0.95);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.detail-img{
    width: 100%;
    height: 450px;
    object-fit: cover;
}

.card-body{
    padding: 35px;
}

.title{
    font-size: 40px;
    font-weight: bold;
    color: #1E3A8A;
}

.desc{
    color: #555;
    font-size: 17px;
    line-height: 1.8;
}

/* STATUS */

.badge{
    padding: 12px 18px;
    border-radius: 12px;
    font-size: 15px;
}

/* MAP */

iframe{
    width: 100%;
    height: 350px;
    border: none;
    border-radius: 20px;
    margin-top: 25px;
}

/* BUTTON */

.btn-kembali{
    background: #2563EB;
    color: white;
    padding: 12px 25px;
    border-radius: 12px;
    text-decoration: none;
    display: inline-block;
    margin-top: 25px;
    transition: 0.3s;
}

.btn-kembali:hover{
    background: #1E3A8A;
    color: white;
}

/* FOOTER */

footer{
    background: #1E3A8A;
    color: white;
    padding: 30px;
    margin-top: 80px;
}

</style>

</head>
<body>

<div class="overlay">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg sticky-top">

<div class="container">

<a class="navbar-brand" href="index.php">
🚮 EcoClean Report
</a>

<div>

<a href="riwayat.php"
class="nav-link d-inline-block">

Kembali

</a>

</div>

</div>

</nav>

<!-- CONTENT -->

<div class="container py-5">

<div class="detail-card">

<!-- FOTO FIX -->

<img src="img/<?= $d['foto'] ?>"
class="detail-img">

<div class="card-body">

<h1 class="title">
<?= $d['nama'] ?>
</h1>

<p class="desc mt-4">
<?= $d['deskripsi'] ?>
</p>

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

<h4 class="mt-5 mb-3">
📍 Lokasi Sampah
</h4>

<iframe
src="https://maps.google.com/maps?q=
<?= $d['latitude'] ?>,
<?= $d['longitude'] ?>&output=embed">
</iframe>

<a href="riwayat.php"
class="btn-kembali">

← Kembali ke Riwayat

</a>

</div>

</div>

</div>

<!-- FOOTER -->

<footer class="text-center">

<h5>
EcoClean Report © 2026
</h5>

<p>
Sistem Pelaporan Sampah Liar Berbasis Web
</p>

</footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>