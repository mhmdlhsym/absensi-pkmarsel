<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Rekap Absensi</title>
<link rel="stylesheet" href="css/modern.css">

<style>
.tab{
display:flex;
gap:10px;
margin-bottom:20px;
}

.tab button{
padding:10px 20px;
border:none;
border-radius:8px;
cursor:pointer;
background:#eee;
font-weight:bold;
}

.activeTab{
background:#4CAF50;
color:white;
}

.modeBtn{
background:linear-gradient(90deg,#4facfe,#00f2fe);
color:white;
padding:12px;
border:none;
width:100%;
text-align:left;
margin-top:8px;
border-radius:8px;
cursor:pointer;
font-weight:bold;
transition:0.3s;
}

.modeBtn:hover{
opacity:0.8;
}

.panel{
display:none;
background:white;
padding:10px;
border-radius:10px;
margin-top:5px;
box-shadow:0px 2px 8px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
font-size:13px;
margin-top:10px;
}

th{
background:#4CAF50;
color:white;
}

th,td{
padding:8px;
border-bottom:1px solid #ddd;
text-align:center;
}

.red{
color:white;
background:#ff4d4d;
border-radius:5px;
padding:3px 8px;
}

.green{
color:white;
background:#28a745;
border-radius:5px;
padding:3px 8px;
}

</style>

</head>

<body>

<div class="sidebar">
<a href="index.php">⬅ Kembali</a>
</div>

<div class="main">

<h2>Rekap Absensi</h2>

<div class="tab">
<button id="btnHarian"
onclick="showTab('harian')"
class="activeTab">
Harian
</button>

<button id="btnBulanan"
onclick="showTab('bulanan')">
Bulanan
</button>
</div>

<!-- ================== HARIAN ================== -->
<div id="harianTab">

<form method="GET">
<input type="hidden" name="tab" value="harian">
<input type="date" name="tanggal">
<input type="submit" value="Tampilkan" class="btn">
</form>

<?php
if(isset($_GET['tab']) && $_GET['tab']=="harian"){

$tgl=$_GET['tanggal'];

$modeList=mysqli_query($koneksi,
"SELECT nama_mode FROM mode_absen");

while($m=mysqli_fetch_array($modeList)){
?>

<button class="modeBtn">
<?= strtoupper($m['nama_mode']); ?>
</button>

<div class="panel">

<table>
<tr>
<th>Nama</th>
<th>Jam</th>
<th>Status</th>
</tr>

<?php

$data=mysqli_query($koneksi,
"SELECT p.nama,a.jam_masuk
FROM pegawai_qr p
LEFT JOIN absensi a
ON p.nip=a.nip
AND a.tanggal='$tgl'
AND a.mode='$m[nama_mode]'
GROUP BY p.nip");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['nama']; ?></td>

<?php if($d['jam_masuk']){ ?>
<td><?= $d['jam_masuk']; ?></td>
<td class="green">HADIR</td>
<?php } else { ?>
<td class="red">-</td>
<td class="red">TIDAK HADIR</td>
<?php } ?>

</tr>

<?php } ?>

</table>

</div>

<?php } } ?>

</div>

<!-- ================== BULANAN ================== -->
<div id="bulananTab" style="display:none;">

<form method="GET">
<input type="hidden" name="tab" value="bulanan">
<input type="month" name="bulan">
<input type="submit" value="Tampilkan" class="btn">
</form>

<?php
if(isset($_GET['tab']) && $_GET['tab']=="bulanan"){

$bulan=$_GET['bulan'];

$modeList=mysqli_query($koneksi,
"SELECT nama_mode FROM mode_absen");

while($m=mysqli_fetch_array($modeList)){
?>

<button class="modeBtn">
<?= strtoupper($m['nama_mode']); ?>
</button>

<div class="panel">

<table>
<tr>
<th>Nama</th>
<th>Hari</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>
</tr>

<?php

$data=mysqli_query($koneksi,
"SELECT p.nama,a.tanggal,a.jam_masuk
FROM pegawai_qr p
LEFT JOIN absensi a
ON p.nip=a.nip
AND DATE_FORMAT(a.tanggal,'%Y-%m')='$bulan'
AND a.mode='$m[nama_mode]'
ORDER BY p.nama,a.tanggal ASC");

while($d=mysqli_fetch_array($data)){

$hariIndo = [
'Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa',
'Wednesday'=>'Rabu','Thursday'=>'Kamis',
'Friday'=>'Jumat','Saturday'=>'Sabtu'
];

?>

<tr>
<td><?= $d['nama']; ?></td>

<?php if($d['tanggal']){ 
$hari=date('l',strtotime($d['tanggal']));
?>
<td><?= $hariIndo[$hari]; ?></td>
<td><?= date('d M Y',strtotime($d['tanggal'])); ?></td>
<td><?= $d['jam_masuk']; ?></td>
<td class="green">HADIR</td>
<?php } else { ?>
<td class="red">-</td>
<td class="red">-</td>
<td class="red">-</td>
<td class="red">TIDAK HADIR</td>
<?php } ?>

</tr>

<?php } ?>

</table>

</div>

<?php } } ?>

</div>

</div>

<script>

function showTab(tab){

document.getElementById("harianTab").style.display="none";
document.getElementById("bulananTab").style.display="none";

document.getElementById("btnHarian")
.classList.remove("activeTab");

document.getElementById("btnBulanan")
.classList.remove("activeTab");

document.getElementById(tab+"Tab")
.style.display="block";

document.getElementById(
tab=="harian"?"btnHarian":"btnBulanan"
).classList.add("activeTab");

}

var btn=document.getElementsByClassName("modeBtn");

for(let i=0;i<btn.length;i++){
btn[i].onclick=function(){
var panel=this.nextElementSibling;
panel.style.display=
panel.style.display=="block"
?"none":"block";
}
}

<?php if(isset($_GET['tab']) && $_GET['tab']=="bulanan"){ ?>

showTab("bulanan");

<?php } else { ?>

showTab("harian");

<?php } ?>
</script>

</body>
</html>