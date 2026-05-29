<?php
session_start();
include 'config/koneksi.php';

$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan"));

$proses = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Diproses'"));

$selesai = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Selesai'"));

$menunggu = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Menunggu'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EcoClean Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    font-family: Poppins;
    background:
    linear-gradient(rgba(255,255,255,0.88),
    rgba(255,255,255,0.88)),
    url('img/bg.png');

    background-size: cover;
    background-position: center;
    background-attachment: fixed;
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

/* MENU NAVBAR */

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

.navbar-toggler{
    border: none;
    background: white;
    border-radius: 10px;
    padding: 8px 12px;
}

/* HERO */

.hero{
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.hero-title{
    font-size: 60px;
    font-weight: bold;
    color: #1E3A8A;
    line-height: 1.2;
}

.hero-text{
    font-size: 18px;
    color: #475569;
    margin-top: 20px;
}

.btn-hero{
    background: #2563EB;
    color: white;
    padding: 15px 35px;
    border-radius: 15px;
    border: none;
    margin-top: 30px;
    font-size: 18px;
    transition: 0.3s ease;
}

.btn-hero:hover{
    background: #1E3A8A;
    transform: translateY(-3px);
}

/* IMAGE */

.hero-img{
    width: 100%;
    animation: naik 3s infinite ease-in-out;
}

@keyframes naik{

0%{
    transform: translateY(0px);
}

50%{
    transform: translateY(-15px);
}

100%{
    transform: translateY(0px);
}

}

/* STATISTIK */

.statistik{
    margin-top: -80px;
}

.stat-card{
    background: rgba(255,255,255,0.95);
    border-radius: 25px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s ease;
    backdrop-filter: blur(5px);
}

.stat-card:hover{
    transform: translateY(-10px);
}

.stat-card i{
    font-size: 50px;
}

.stat-card h1{
    font-size: 50px;
    font-weight: bold;
}

.icon-total{
    color: #2563EB;
}

.icon-menunggu{
    color: #EF4444;
}

.icon-proses{
    color: #F59E0B;
}

.icon-selesai{
    color: #10B981;
}

/* FITUR */

.section-title{
    text-align: center;
    font-size: 45px;
    font-weight: bold;
    color: #1E3A8A;
}

.feature-card{
    background: rgba(255,255,255,0.95);
    border-radius: 25px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s ease;
    height: 100%;
}

.feature-card:hover{
    transform: translateY(-10px);
}

.feature-card i{
    font-size: 60px;
    color: #2563EB;
    margin-bottom: 20px;
}

/* CARA KERJA */

.step-card{
    background: rgba(255,255,255,0.95);
    border-radius: 25px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    height: 100%;
}

.step-number{
    width: 70px;
    height: 70px;
    background: #2563EB;
    color: white;
    border-radius: 50%;
    margin: auto;
    line-height: 70px;
    font-size: 30px;
    font-weight: bold;
}

/* GRAFIK */

.chart-box{
    background: rgba(255,255,255,0.95);
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

canvas{
    max-height: 320px !important;
}

/* FOOTER */

footer{
    background: #1E3A8A;
    color: white;
    padding: 30px;
    margin-top: 100px;
}

/* RESPONSIVE */

@media(max-width:768px){

.hero-title{
    font-size: 40px;
}

.hero{
    text-align: center;
    padding-top: 50px;
}

.statistik{
    margin-top: 30px;
}

}

</style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg shadow-sm sticky-top">

<div class="container">

<a class="navbar-brand" href="#">
🚮 EcoClean Report
</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link active" href="#">
Beranda
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#fitur">
Fitur
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="riwayat.php">
Riwayat
</a>
</li>

<li class="nav-item">

<?php if(isset($_SESSION['admin'])){ ?>

<a class="nav-link" href="admin/dashboard.php">
Dashboard Admin
</a>

<?php } else { ?>

<a class="nav-link" href="admin/login.php">
Admin
</a>

<?php } ?>

</li>

</ul>

</div>
</div>
</nav>

<!-- HERO -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<h1 class="hero-title">
Laporkan Sampah Liar Dengan Cepat & Mudah
</h1>

<p class="hero-text">

Sistem pelaporan sampah liar berbasis web untuk membantu masyarakat menjaga lingkungan tetap bersih, sehat, dan nyaman.

</p>

<a href="lapor.php">

<button class="btn-hero">

<i class="bi bi-send-fill"></i>
Laporkan Sekarang

</button>

</a>

</div>

<div class="col-md-6 text-center">

<img src="img/eco.png"
class="hero-img">

</div>

</div>
</div>
</section>

<!-- STATISTIK -->

<section class="statistik">

<div class="container">

<div class="row g-4">

<div class="col-md-3">

<div class="stat-card text-center">

<i class="bi bi-clipboard-data icon-total"></i>

<h1><?= $total ?></h1>

<p>Total Laporan</p>

</div>
</div>

<div class="col-md-3">

<div class="stat-card text-center">

<i class="bi bi-hourglass-split icon-menunggu"></i>

<h1><?= $menunggu ?></h1>

<p>Menunggu</p>

</div>
</div>

<div class="col-md-3">

<div class="stat-card text-center">

<i class="bi bi-arrow-repeat icon-proses"></i>

<h1><?= $proses ?></h1>

<p>Diproses</p>

</div>
</div>

<div class="col-md-3">

<div class="stat-card text-center">

<i class="bi bi-check-circle icon-selesai"></i>

<h1><?= $selesai ?></h1>

<p>Selesai</p>

</div>
</div>

</div>
</div>
</section>

<!-- FITUR -->

<section class="py-5" id="fitur">

<div class="container">

<h1 class="section-title mb-5">
Fitur Unggulan
</h1>

<div class="row g-4">

<div class="col-md-3">

<div class="feature-card">

<i class="bi bi-geo-alt-fill"></i>

<h4>GPS Otomatis</h4>

<p>
Lokasi sampah otomatis terdeteksi realtime.
</p>

</div>
</div>

<div class="col-md-3">

<div class="feature-card">

<i class="bi bi-image-fill"></i>

<h4>Upload Foto</h4>

<p>
Unggah kondisi sampah secara langsung.
</p>

</div>
</div>

<div class="col-md-3">

<div class="feature-card">

<i class="bi bi-bar-chart-fill"></i>

<h4>Grafik Laporan</h4>

<p>
Pantau statistik laporan sampah realtime.
</p>

</div>
</div>

<div class="col-md-3">

<div class="feature-card">

<i class="bi bi-check2-circle"></i>

<h4>Tracking Status</h4>

<p>
Pantau proses penanganan laporan.
</p>

</div>
</div>

</div>
</div>
</section>

<!-- GRAFIK -->

<section class="py-5">

<div class="container">

<h1 class="section-title mb-5">
Statistik Pelaporan
</h1>

<div class="chart-box">

<canvas id="chart"></canvas>

</div>

</div>
</section>

<!-- CARA KERJA -->

<section class="py-5">

<div class="container">

<h1 class="section-title mb-5">
Cara Kerja Sistem
</h1>

<div class="row g-4">

<div class="col-md-3">

<div class="step-card">

<div class="step-number">
1
</div>

<h4 class="mt-4">
Ambil Foto
</h4>

<p>
Foto kondisi sampah liar.
</p>

</div>
</div>

<div class="col-md-3">

<div class="step-card">

<div class="step-number">
2
</div>

<h4 class="mt-4">
Kirim Laporan
</h4>

<p>
Isi form dan kirim laporan.
</p>

</div>
</div>

<div class="col-md-3">

<div class="step-card">

<div class="step-number">
3
</div>

<h4 class="mt-4">
Diproses
</h4>

<p>
Admin menerima dan memproses laporan.
</p>

</div>
</div>

<div class="col-md-3">

<div class="step-card">

<div class="step-number">
4
</div>

<h4 class="mt-4">
Selesai
</h4>

<p>
Sampah berhasil ditangani.
</p>

</div>
</div>

</div>
</div>
</section>

<!-- CTA -->

<section class="py-5">

<div class="container">

<div class="stat-card text-center">

<h1 class="mb-4">
Mari Jaga Lingkungan Bersama 🌱
</h1>

<p>
Laporkan titik sampah liar sekarang dan bantu menciptakan kota yang lebih bersih.
</p>

<a href="lapor.php">

<button class="btn-hero">

Laporkan Sekarang

</button>

</a>

</div>
</div>
</section>

<!-- FOOTER -->

<footer class="text-center">

<h5>
EcoClean Report © 2026
</h5>

<p>
Sistem Pelaporan Sampah Liar Berbasis Web
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
document.getElementById('chart');

new Chart(ctx, {

type: 'bar',

data: {

labels: [
'Menunggu',
'Diproses',
'Selesai'
],

datasets: [{

label: 'Jumlah Laporan',

data: [
<?= $menunggu ?>,
<?= $proses ?>,
<?= $selesai ?>
],

backgroundColor: [
'#EF4444',
'#F59E0B',
'#10B981'
],

borderRadius: 12

}]

},

options: {

responsive: true,

plugins: {

legend: {
display: false
}

},

scales: {

y: {
beginAtZero: true
}

}

}

});

</script>

</body>
</html>