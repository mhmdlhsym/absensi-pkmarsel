<?php
include "koneksi.php";

if(isset($_GET['excel'])){

$bulan=$_GET['bulan'];

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Absensi_$bulan.xls");

// ambil hari kerja
$set=mysqli_fetch_array(
mysqli_query($koneksi,
"SELECT hari_kerja FROM pengaturan")
);

$hariSet=explode(",",$set['hari_kerja']);

$hari_kerja=0;

for($i=1;$i<=date('t',strtotime($bulan));$i++){

$tgl=date("Y-m-$i",strtotime($bulan));
$day=date("N",strtotime($tgl));

$cekLibur=mysqli_num_rows(
mysqli_query($koneksi,
"SELECT * FROM libur
WHERE tanggal='$tgl'")
);

if(in_array($day,$hariSet)
&& $cekLibur==0){

$hari_kerja++;
}
}

// tabel excel
echo "<table border='1'>";
echo "<tr>
<th>Nama</th>
<th>Hadir</th>
<th>Telat</th>
<th>Tidak Hadir</th>
</tr>";

$data=mysqli_query($koneksi,
"SELECT p.nip,p.nama,
COUNT(a.jam_masuk) as hadir,
SUM(a.status_telat='TELAT') as telat
FROM pegawai_qr p
LEFT JOIN absensi a
ON p.nip=a.nip
AND DATE_FORMAT(a.tanggal,'%Y-%m')='$bulan'
GROUP BY p.nip");

while($d=mysqli_fetch_array($data)){

$tidak=$hari_kerja-$d['hadir'];

echo "<tr>
<td>$d[nama]</td>
<td>$d[hadir]</td>
<td>$d[telat]</td>
<td>$tidak</td>
</tr>";
}

echo "</table>";

exit;
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Rekap Bulanan</title>
<link rel="stylesheet" href="css/modern.css">

<style>
.stat{
display:flex;
gap:20px;
margin-top:20px;
}

.box{
flex:1;
background:white;
padding:20px;
border-radius:15px;
text-align:center;
box-shadow:0px 4px 10px rgba(0,0,0,0.1);
}

.red{color:red;}
.green{color:green;}

table{
width:100%;
margin-top:20px;
border-collapse:collapse;
}

th,td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}
</style>

</head>

<body>

<div class="sidebar">
<a href="index.php">⬅ Kembali</a>
</div>

<div class="main">

<div class="card">
<h2>Rekap Bulanan Pegawai</h2>

<form method="GET">
<input type="month" name="bulan" required>
<input type="submit" value="Tampilkan" class="btn">
<button type="submit"
name="excel"
value="1"
class="btn">
Export Excel
</button>
</form>

<?php
if(isset($_GET['bulan'])){

$bulan=$_GET['bulan'];

// hitung hari kerja (senin-jumat)
$start=date("Y-m-01",strtotime($bulan));
$end=date("Y-m-t",strtotime($bulan));

$set=mysqli_fetch_array(
mysqli_query($koneksi,
"SELECT hari_kerja FROM pengaturan")
);

$hariSet=explode(",",$set['hari_kerja']);

$hari_kerja=0;

for($i=1;$i<=date('t',strtotime($bulan));$i++){

$tgl=date("Y-m-$i",strtotime($bulan));
$day=date("N",strtotime($tgl));

$cekLibur=mysqli_num_rows(
mysqli_query($koneksi,
"SELECT * FROM libur
WHERE tanggal='$tgl'")
);

if(in_array($day,$hariSet)
&& $cekLibur==0){

$hari_kerja++;
}
}
for($i=1;$i<=date('t',strtotime($bulan));$i++){
$tgl=date("Y-m-$i",strtotime($bulan));
$day=date("N",strtotime($tgl));
if($day<6){
$hari_kerja++;
}
}

// total telat
$total_telat=0;
$total_tidak=0;
?>

<div class="stat">

<div class="box">
<h3>Hari Kerja</h3>
<h1><?= $hari_kerja ?></h1>
</div>

<div class="box">
<h3>Total Telat</h3>
<h1 class="red" id="ttlTelat"></h1>
</div>

<div class="box">
<h3>Total Tidak Hadir</h3>
<h1 class="red" id="ttlTidak"></h1>
</div>

</div>

<div class="card">
<table>
<tr>
<th>Nama</th>
<th>Hadir</th>
<th>Telat</th>
<th>Tidak Hadir</th>
</tr>


<?php

$data=mysqli_query($koneksi,
"SELECT p.nip,p.nama,
COUNT(a.jam_masuk) as hadir,
SUM(a.status_telat='TELAT') as telat
FROM pegawai_qr p
LEFT JOIN absensi a
ON p.nip=a.nip
AND DATE_FORMAT(a.tanggal,'%Y-%m')='$bulan'
GROUP BY p.nip");

while($d=mysqli_fetch_array($data)){

$tidak=$hari_kerja-$d['hadir'];

$total_telat+=$d['telat'];
$total_tidak+=$tidak;
?>

<tr>
<td><?= $d['nama']; ?></td>
<td class="green"><?= $d['hadir']; ?></td>
<td class="red"><?= $d['telat']; ?></td>
<td class="red"><?= $tidak; ?></td>
</tr>

<?php } ?>

</table>
</div>

<script>
document.getElementById("ttlTelat")
.innerText="<?= $total_telat ?>";

document.getElementById("ttlTidak")
.innerText="<?= $total_tidak ?>";
</script>

<?php } ?>

</div>

</body>
</html>