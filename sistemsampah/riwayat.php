<?php
include 'config/koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM laporan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Riwayat Laporan</title>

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
    transform: translateY(-2px);
}

.nav-link.active{
    background: white;
    color: #1E3A8A !important;
    font-weight: bold;
}

/* TITLE */

.title{
    font-size: 45px;
    font-weight: bold;
    color: #1E3A8A;
}

/* CARD */

.card{
    border: none;
    border-radius: 25px;
    overflow: hidden;
    transition: 0.3s;
    background: rgba(255,255,255,0.95);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.card:hover{
    transform: translateY(-8px);
}

.card img{
    height: 250px;
    object-fit: cover;
    width: 100%;
}

.card-body{
    padding: 25px;
}

.card h5{
    font-weight: bold;
    color: #1E3A8A;
}

.card p{
    color: #555;
}

/* BUTTON */

.btn-detail{
    background: #2563EB;
    color: white;
    border-radius: 12px;
    padding: 12px;
    text-decoration: none;
    display: block;
    text-align: center;
    transition: 0.3s;
    font-weight: 500;
}

.btn-detail:hover{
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

/* RESPONSIVE */

@media(max-width:768px){

.title{
    font-size: 35px;
}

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

<button class="navbar-toggler bg-white"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">
Beranda
</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="riwayat.php">
Riwayat
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="lapor.php">
Lapor
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- CONTENT -->

<div class="container py-5">

<h1 class="title text-center mb-5">
Riwayat Pelaporan Sampah
</h1>

<div class="row">

<?php while($d=mysqli_fetch_array($data)){ ?>

<div class="col-md-4 mb-4">

<div class="card h-100">

<!-- FOTO FIX -->

<img src="img/<?= $d['foto'] ?>"
class="card-img-top">

<div class="card-body">

<h5>
<?= $d['nama'] ?>
</h5>

<p>
<?= substr($d['deskripsi'],0,100) ?>...
</p>

<?php

if($d['status']=="Menunggu"){

echo "<span class='badge bg-danger mb-3'>
Menunggu
</span>";

}

elseif($d['status']=="Diproses"){

echo "<span class='badge bg-warning text-dark mb-3'>
Diproses
</span>";

}

else{

echo "<span class='badge bg-success mb-3'>
Selesai
</span>";

}

?>

<a href="detail.php?id=<?= $d['id'] ?>"
class="btn-detail mt-3">

Lihat Detail

</a>

</div>

</div>

</div>

<?php } ?>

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