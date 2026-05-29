<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Form Pelaporan</title>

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

/* CONTAINER */

.form-section{
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 50px 0;
}

/* CARD */

.form-card{
    background: rgba(255,255,255,0.95);
    border-radius: 30px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    backdrop-filter: blur(5px);
}

/* TITLE */

.form-title{
    font-size: 45px;
    font-weight: bold;
    color: #1E3A8A;
}

/* INPUT */

.form-control{
    height: 55px;
    border-radius: 15px;
    border: 1px solid #CBD5E1;
}

.form-control:focus{
    border-color: #2563EB;
    box-shadow: 0 0 10px rgba(37,99,235,0.2);
}

textarea.form-control{
    height: 120px;
}

/* BUTTON */

.btn-kirim{
    background: #2563EB;
    color: white;
    border: none;
    padding: 15px;
    border-radius: 15px;
    font-size: 18px;
    transition: 0.3s;
    font-weight: 500;
}

.btn-kirim:hover{
    background: #1E3A8A;
    transform: translateY(-3px);
}

/* PREVIEW */

.preview{
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 20px;
    display: none;
    margin-top: 15px;
}

/* INFO BOX */

.info-box{
    background: rgba(255,255,255,0.9);
    padding: 25px;
    border-radius: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.info-box h5{
    color: #1E3A8A;
    font-weight: bold;
}

.info-box ul li{
    margin-bottom: 10px;
    color: #475569;
}

/* FOOTER */

footer{
    background: #1E3A8A;
    color: white;
    padding: 30px;
}

/* RESPONSIVE */

@media(max-width:768px){

.form-title{
    font-size: 35px;
}

}

</style>

</head>
<body>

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
<a class="nav-link active" href="lapor.php">
Lapor
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="riwayat.php">
Riwayat
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- FORM -->

<section class="form-section">

<div class="container">

<div class="row align-items-center g-5">

<!-- KIRI -->

<div class="col-md-5">

<h1 class="form-title">
Laporkan Sampah Liar
</h1>

<p class="mt-4 text-secondary">

Bantu menjaga lingkungan dengan melaporkan titik sampah liar atau TPS ilegal secara cepat dan realtime.

</p>

<div class="info-box mt-4">

<h5>
<i class="bi bi-info-circle-fill"></i>
Informasi
</h5>

<ul class="mt-3">

<li>Pastikan lokasi aktif</li>
<li>Upload foto yang jelas</li>
<li>Isi deskripsi singkat</li>
<li>Laporan akan diproses admin</li>

</ul>

</div>

</div>

<!-- KANAN -->

<div class="col-md-7">

<div class="form-card">

<h3 class="mb-4 fw-bold text-primary">
Form Pelaporan
</h3>

<form action="simpan_laporan.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label class="mb-2 fw-semibold">
Nama Pelapor
</label>

<input type="text"
name="nama"
class="form-control"
placeholder="Masukkan nama"
required>

</div>

<div class="mb-3">

<label class="mb-2 fw-semibold">
Deskripsi Sampah
</label>

<textarea
name="deskripsi"
class="form-control"
placeholder="Contoh: terdapat tumpukan sampah di pinggir jalan..."
required></textarea>

</div>

<div class="mb-3">

<label class="mb-2 fw-semibold">
Upload Foto
</label>

<input type="file"
name="foto"
class="form-control"
accept="image/*"
required
onchange="previewImage(event)">

<img id="preview"
class="preview">

</div>
<div class="mt-3">

<label class="mb-2">
Lokasi GPS
</label>

<input type="text"
id="lokasi"
class="form-control"
readonly>

</div>

<input type="hidden"
name="latitude"
id="latitude">

<input type="hidden"
name="longitude"
id="longitude">

<button class="btn-kirim w-100">

<i class="bi bi-send-fill"></i>
Kirim Laporan

</button>

</form>

</div>

</div>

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

<script>

navigator.geolocation.getCurrentPosition(function(position){

document.getElementById("latitude").value =
position.coords.latitude;

document.getElementById("longitude").value =
position.coords.longitude;

document.getElementById("lokasi").value =
position.coords.latitude + ", " +
position.coords.longitude;

});

/* PREVIEW IMAGE */

function previewImage(event){

const preview =
document.getElementById('preview');

preview.src =
URL.createObjectURL(event.target.files[0]);

preview.style.display = "block";

}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>