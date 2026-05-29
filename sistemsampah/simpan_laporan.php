<?php

include 'config/koneksi.php';

$nama       = $_POST['nama'];
$deskripsi  = $_POST['deskripsi'];
$latitude   = $_POST['latitude'];
$longitude  = $_POST['longitude'];

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

/* pindahkan foto ke folder img */
move_uploaded_file($tmp, "img/".$foto);

/* simpan ke database */
mysqli_query($conn,"INSERT INTO laporan
(nama,deskripsi,foto,latitude,longitude)
VALUES
('$nama','$deskripsi','$foto','$latitude','$longitude')");

header("Location:index.php");

?>