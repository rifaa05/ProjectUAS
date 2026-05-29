<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
}

include '../config/koneksi.php';

$menunggu = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Menunggu'"));

$diproses = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Diproses'"));

$selesai = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Selesai'"));

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Grafik Pelaporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    width: 260px;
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
    margin-left: 260px;
    padding: 35px;
}

.title{
    font-size: 32px;
    font-weight: bold;
    color: #1E3A8A;
}

/* CHART */

.chart-box{
    background: rgba(255,255,255,0.95);
    border-radius: 25px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    max-width: 700px;
}

.chart-title{
    font-size: 22px;
    font-weight: bold;
    color: #1E3A8A;
    margin-bottom: 20px;
}

canvas{
    max-height: 350px !important;
}

/* INFO CARD */

.info-card{
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.info-item{
    background: white;
    padding: 20px;
    border-radius: 20px;
    flex: 1;
    min-width: 180px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.info-item h2{
    font-size: 35px;
    font-weight: bold;
}

.info-item p{
    margin: 0;
    color: #666;
}

.menunggu{
    border-left: 6px solid #EF4444;
}

.diproses{
    border-left: 6px solid #F59E0B;
}

.selesai{
    border-left: 6px solid #10B981;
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

.chart-box{
    max-width: 100%;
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

<a href="laporan.php">

<i class="bi bi-clipboard-data-fill"></i>
Data Laporan

</a>

<a href="grafik.php" class="active">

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
Grafik Pelaporan Sampah
</h1>

<!-- CARD INFO -->

<div class="info-card">

<div class="info-item menunggu">

<h2><?= $menunggu ?></h2>
<p>Menunggu</p>

</div>

<div class="info-item diproses">

<h2><?= $diproses ?></h2>
<p>Diproses</p>

</div>

<div class="info-item selesai">

<h2><?= $selesai ?></h2>
<p>Selesai</p>

</div>

</div>

<!-- CHART -->

<div class="chart-box">

<h4 class="chart-title">
Statistik Status Pelaporan
</h4>

<canvas id="chart"></canvas>

</div>

</div>

<script>

const ctx =
document.getElementById('chart');

new Chart(ctx, {

type: 'doughnut',

data: {

labels: [
'Menunggu',
'Diproses',
'Selesai'
],

datasets: [{

data: [
<?= $menunggu ?>,
<?= $diproses ?>,
<?= $selesai ?>
],

backgroundColor: [
'#EF4444',
'#F59E0B',
'#10B981'
],

borderWidth: 0,
hoverOffset: 15

}]

},

options: {

responsive: true,

maintainAspectRatio: false,

plugins: {

legend: {

position: 'bottom',

labels: {
padding: 20,
font: {
size: 14
}
}

}

}

}

});

</script>

</body>
</html>