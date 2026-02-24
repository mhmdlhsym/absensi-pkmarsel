<?php
include "koneksi.php";

$bulan=date("Y-m");

// hadir
$q1=mysqli_fetch_array(mysqli_query($koneksi,
"SELECT COUNT(*) as hadir
FROM absensi
WHERE DATE_FORMAT(tanggal,'%Y-%m')='$bulan'
AND jam_masuk IS NOT NULL"));

// telat
$q2=mysqli_fetch_array(mysqli_query($koneksi,
"SELECT COUNT(*) as telat
FROM absensi
WHERE DATE_FORMAT(tanggal,'%Y-%m')='$bulan'
AND status_telat='TELAT'"));

$hadir=$q1['hadir'];
$telat=$q2['telat'];
$tidak=$hadir-$telat;
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<title>DASHBOARD ABSENSI</title>
<link rel="stylesheet" href="css/modern.css">
</head>

<body>

<div class="sidebar">
<h2>ABSENSI QR</h2>

<a href="index.php">Dashboard</a>
<a href="scan.php">Scan Absen</a>
<a href="buat_qr.php">Buat QR</a>
<a href="rekap.php">Rekap Bulanan</a>
<a href="rekap_bulanan.php">Rekap Telat</a>
<a href="data_qr.php">Data QR Pegawai</a>
<a href="pengaturan.php">Pengaturan Jam</a>
</div>

<div class="main">
<div class="card">
<h3>Grafik Absensi Bulan Ini</h3>
<canvas id="chartAbsen"></canvas>
</div>
<div class="card">
<h2>Dashboard Absensi Pegawai</h2>
<p>Monitoring Kehadiran Staf Puskesmas</p>
</div>

<div class="card">
<a href="scan.php">
<button class="btn">Mulai Scan</button>
</a>
</div>

</div>
<script>

const ctx = document.getElementById('chartAbsen');

new Chart(ctx, {
type: 'bar',
data: {
labels: ['Hadir','Telat','Tidak Hadir'],
datasets: [{
label: 'Rekap Absensi',
data: [
<?= $hadir ?>,
<?= $telat ?>,
<?= $tidak ?>
],
backgroundColor: [
'green',
'red',
'orange'
],
borderRadius:10
}]
},
options:{
responsive:true,
plugins:{
legend:{display:false}
},
scales:{
y:{
beginAtZero:true
}
}
}
});

</script>
</body>
</html>