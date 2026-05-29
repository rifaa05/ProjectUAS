<?php
session_start();

include '../config/koneksi.php';

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$cek = mysqli_query($conn,
"SELECT * FROM admin
WHERE username='$username'
AND password='$password'");

if(mysqli_num_rows($cek)>0){

$_SESSION['admin']=true;

header("Location:dashboard.php");

}else{

echo "
<script>
alert('Login gagal');
window.location='login.php';
</script>
";

}

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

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

/* LOGIN */

.login-section{
    min-height: 85vh;
    display: flex;
    align-items: center;
}

.login-card{
    background: rgba(255,255,255,0.95);
    border-radius: 30px;
    padding: 45px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    backdrop-filter: blur(5px);
}

.login-title{
    font-size: 42px;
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

/* BUTTON */

.btn-login{
    background: #2563EB;
    color: white;
    border: none;
    height: 55px;
    border-radius: 15px;
    font-size: 18px;
    transition: 0.3s;
    font-weight: 500;
}

.btn-login:hover{
    background: #1E3A8A;
    transform: translateY(-3px);
}

/* FOOTER */

footer{
    background: #1E3A8A;
    color: white;
    padding: 30px;
}

/* RESPONSIVE */

@media(max-width:768px){

.login-title{
    font-size: 35px;
}

}

</style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="../index.php">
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
<a class="nav-link" href="../index.php">
Beranda
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="../riwayat.php">
Riwayat
</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="login.php">
Admin
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- LOGIN -->

<section class="login-section">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="login-card">

<h1 class="login-title text-center mb-4">
Admin Login
</h1>

<p class="text-center text-secondary mb-4">
Silahkan login untuk mengakses dashboard admin.
</p>

<form method="POST">

<div class="mb-3">

<input type="text"
name="username"
class="form-control"
placeholder="Username"
required>

</div>

<div class="mb-4">

<input type="password"
name="password"
class="form-control"
placeholder="Password"
required>

</div>

<button name="login"
class="btn-login w-100">

<i class="bi bi-box-arrow-in-right"></i>
Login

</button>

</form>

<div class="text-center mt-4">

<a href="../index.php"
class="text-decoration-none fw-semibold"
style="color:#2563EB;">

← Kembali ke Website

</a>

</div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>