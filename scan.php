<?php
include "koneksi.php";
$modeList=mysqli_query($koneksi,
"SELECT * FROM mode_absen");
?>
<!DOCTYPE html>
<html>
<head>
<title>SCAN ABSEN</title>
<link rel="stylesheet" href="css/modern.css">
<script src="https://unpkg.com/html5-qrcode"></script>

<style>

.modeBtn{
padding:10px 20px;
margin:5px;
border:none;
border-radius:10px;
cursor:pointer;
}

.hadir{background:green;color:white;}
.pulang{background:blue;color:white;}

#notif{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.7);
display:none;
align-items:center;
justify-content:center;
z-index:999;
}

#notifBox{
background:#4CAF50;
color:white;
padding:30px;
border-radius:20px;
text-align:center;
animation:zoom 0.5s;
}

@keyframes zoom{
from{transform:scale(0)}
to{transform:scale(1)}
}
</style>

</head>

<body>

<div class="sidebar">
<a href="index.php">⬅ Kembali</a>
</div>

<div class="main">

<div class="card">

<h2>Pilih Mode Absen</h2>

<?php while($m=mysqli_fetch_array($modeList)){ ?>

<button class="modeBtn hadir"
onclick="setMode('<?= $m['nama_mode']; ?>')">

<?= strtoupper($m['nama_mode']); ?>

</button>

<?php } ?>

<h3 id="modeText">Mode: MASUK</h3>

</div>

<div class="card">
<h2>Scan ID Card Pegawai</h2>
<div id="reader" style="width:300px"></div>
</div>

</div>

<!-- NOTIFIKASI -->
<div id="notif">
<div id="notifBox">
<h2 id="namaPegawai"></h2>
<p id="statusMode"></p>
<p id="jamAbsen"></p>
</div>
</div>

<script>

let mode="masuk";

function setMode(m){
mode=m;
document.getElementById("modeText")
.innerText="Mode: "+m.toUpperCase();
}

function tampilNotif(nama){

document.getElementById("namaPegawai").innerText=nama;
document.getElementById("statusMode").innerText=
"ABSEN "+mode.toUpperCase();

document.getElementById("jamAbsen").innerText=
new Date().toLocaleTimeString();

document.getElementById("notif").style.display="flex";

setTimeout(()=>{
document.getElementById("notif").style.display="none";
scanner.resume();
},2000);

}

function onScanSuccess(decodedText){

scanner.pause();

fetch("simpan.php?nip="+decodedText+
"&mode="+mode)

.then(res=>res.json())
.then(data=>{

if(data.status=="ok"){
tampilNotif(data.nama);
}

});

}

let scanner=new Html5QrcodeScanner(
"reader",{fps:10,qrbox:250});

scanner.render(onScanSuccess);

</script>

</body>
</html>