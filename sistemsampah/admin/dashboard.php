<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
}

include '../config/koneksi.php';

$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan"));

$menunggu = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Menunggu'"));

$proses = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Diproses'"));

$selesai = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM laporan WHERE status='Selesai'"));

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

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

/* TITLE */

.title{
    font-size: 38px;
    font-weight: bold;
    color: #1E3A8A;
}

/* CARD */

.card-dashboard{
    background: rgba(255,255,255,0.95);
    border-radius: 30px;
    padding: 35px;

    box-shadow: 0 10px 30px rgba(0,0,0,0.1);

    transition: 0.3s;
    height: 100%;
}

.card-dashboard:hover{
    transform: translateY(-8px);
}

.card-dashboard i{
    font-size: 55px;
}

.card-dashboard h1{
    font-size: 50px;
    font-weight: bold;
}

/* CHART */

.chart-box{
    background: rgba(255,255,255,0.95);
    border-radius: 30px;
    padding: 30px;
    margin-top: 40px;

    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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

<a href="dashboard.php" class="active">

<i class="bi bi-grid-fill"></i>
Dashboard

</a>

<a href="laporan.php">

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
Dashboard Admin
</h1>

<div class="row g-4">

<div class="col-md-3">

<div class="card-dashboard text-center">

<i class="bi bi-clipboard-data text-primary"></i>

<h1 class="mt-3">
<?= $total ?>
</h1>

<p>Total Laporan</p>

</div>

</div>

<div class="col-md-3">

<div class="card-dashboard text-center">

<i class="bi bi-hourglass-split text-danger"></i>

<h1 class="mt-3">
<?= $menunggu ?>
</h1>

<p>Menunggu</p>

</div>

</div>

<div class="col-md-3">

<div class="card-dashboard text-center">

<i class="bi bi-arrow-repeat text-warning"></i>

<h1 class="mt-3">
<?= $proses ?>
</h1>

<p>Sedang Diproses</p>

</div>

</div>

<div class="col-md-3">

<div class="card-dashboard text-center">

<i class="bi bi-check-circle-fill text-success"></i>

<h1 class="mt-3">
<?= $selesai ?>
</h1>

<p>Laporan Selesai</p>

</div>

</div>

</div>

<!-- CHART -->

<div class="chart-box">

<h4 class="mb-4">
Grafik Pelaporan Sampah
</h4>

<canvas id="grafik"></canvas>

</div>

</div>

<script>

const ctx =
document.getElementById('grafik');

new Chart(ctx, {

type: 'bar',

data: {

labels: [
'Total',
'Menunggu',
'Diproses',
'Selesai'
],

datasets: [{

label: 'Data Pelaporan',

data: [
<?= $total ?>,
<?= $menunggu ?>,
<?= $proses ?>,
<?= $selesai ?>
],

backgroundColor: [
'#2563EB',
'#EF4444',
'#F59E0B',
'#10B981'
],

borderRadius: 10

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