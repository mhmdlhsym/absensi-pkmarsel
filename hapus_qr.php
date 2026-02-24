<?php
include "koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($koneksi,
"SELECT * FROM pegawai_qr WHERE id='$id'");
$d=mysqli_fetch_array($data);

unlink($d['file_qr']);

mysqli_query($koneksi,
"DELETE FROM pegawai_qr
WHERE id='$id'");

echo "<script>
alert('Data Dihapus');
location='data_qr.php';
</script>";
?>