<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Pengaturan Absensi</title>
<link rel="stylesheet" href="css/modern.css">
</head>

<body>

<div class="sidebar">
<a href="index.php">⬅ Kembali</a>
</div>

<div class="main">

<div class="card">

<h2>Pengaturan Absensi</h2>

<?php
$data=mysqli_fetch_array(
mysqli_query($koneksi,"SELECT * FROM pengaturan")
);

$hari=explode(",",$data['hari_kerja']);
?>

<form method="POST">

Jam Masuk :
<input type="time" name="masuk"
value="<?= $data['jam_masuk']; ?>">

<br><br>

Jam Pulang :
<input type="time" name="pulang"
value="<?= $data['jam_pulang']; ?>">

<br><br>

Hari Kerja :

<?php
$namaHari=[
1=>"Senin",2=>"Selasa",3=>"Rabu",
4=>"Kamis",5=>"Jumat",6=>"Sabtu",7=>"Minggu"
];

foreach($namaHari as $k=>$v){
$cek=in_array($k,$hari)?"checked":"";
echo "<label>
<input type='checkbox'
name='hari[]'
value='$k' $cek> $v
</label> ";
}
?>

<br><br>

<input type="submit"
name="simpan"
value="Simpan"
class="btn">

</form>

</div>

<div class="card">
<h3>Tambah Tanggal Merah</h3>

<form method="POST">
<input type="date" name="tgl">
<input type="text"
name="ket"
placeholder="Keterangan">
<input type="submit"
name="libur"
value="Tambah"
class="btn">
</form>

</div>

</div>

</body>
</html>

<?php

if(isset($_POST['simpan'])){

$masuk=$_POST['masuk'];
$pulang=$_POST['pulang'];
$hari=implode(",",$_POST['hari']);

mysqli_query($koneksi,
"UPDATE pengaturan SET
jam_masuk='$masuk',
jam_pulang='$pulang',
hari_kerja='$hari'");
}

if(isset($_POST['libur'])){

$tgl=$_POST['tgl'];
$ket=$_POST['ket'];

mysqli_query($koneksi,
"INSERT INTO libur
(tanggal,keterangan)
VALUES
('$tgl','$ket')");
}
?>