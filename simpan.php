<?php
include "koneksi.php";

$nip=$_GET['nip'];
$mode=$_GET['mode'];

$tanggal=date("Y-m-d");
$jam=date("H:i:s");

$q=mysqli_query($koneksi,
"SELECT nama FROM pegawai_qr
WHERE nip='$nip'");

$d=mysqli_fetch_array($q);
$nama=$d['nama'];

if($mode=="masuk"){

$set=mysqli_fetch_array(
mysqli_query($koneksi,
"SELECT jam_masuk FROM pengaturan")
);

$batas=$set['jam_masuk'];

$status=($jam>$batas)
? "TELAT"
: "TEPAT";

mysqli_query($koneksi,
"INSERT INTO absensi
(nip,tanggal,jam_masuk,status,status_telat,mode)
VALUES
('$nip','$tanggal','$jam','HADIR','$status','$mode')");
}

else if($mode=="pulang"){

mysqli_query($koneksi,
"UPDATE absensi
SET jam_pulang='$jam'
WHERE nip='$nip'
AND tanggal='$tanggal'");
}

else{

mysqli_query($koneksi,
"INSERT INTO absensi
(nip,tanggal,jam_masuk,mode)
VALUES
('$nip','$tanggal','$jam','$mode')");
}

echo json_encode([
"status"=>"ok",
"nama"=>$nama
]);
?>