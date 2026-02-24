<!DOCTYPE html>
<html>
<head>
<title>Buat QR Pegawai</title>
<link rel="stylesheet" href="css/modern.css">
</head>

<body>

<div class="sidebar">
<a href="index.php">⬅ Kembali</a>
</div>

<div class="main">

<div class="card">

<h2>Form QR Pegawai</h2>

<form method="POST">

<label>NIP/NIK</label>
<input type="text" name="nip" required>

<br><br>

<label>Nama Pegawai</label>
<input type="text" name="nama" required>

<br><br>

<input type="submit"
name="buat"
value="Generate QR"
class="btn">

</form>

<?php

if(isset($_POST['buat'])){

require_once "koneksi.php";

// LOAD LIBRARY SETELAH KLIK
require_once __DIR__."/phpqrcode/qrlib.php";

$folder = __DIR__."/temp/";

if(!file_exists($folder)){
mkdir($folder,0777,true);
}

$nip  = mysqli_real_escape_string($koneksi,$_POST['nip']);
$nama = mysqli_real_escape_string($koneksi,$_POST['nama']);

$file_name = $nip.".png";
$file_path = $folder.$file_name;

// GENERATE QR
QRcode::png($nip,$file_path,QR_ECLEVEL_L,5);

// SIMPAN KE DB
mysqli_query($koneksi,"
INSERT INTO pegawai_qr
(nip,nama,file_qr)
VALUES
('$nip','$nama','temp/$file_name')
");

// TAMPILKAN
echo "<br><h3>QR BERHASIL DIBUAT</h3>";
echo "<img src='temp/$file_name'>";

}

?>

</div>

</div>

</body>
</html>