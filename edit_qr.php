<?php
include "koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($koneksi,
"SELECT * FROM pegawai_qr WHERE id='$id'");

$d=mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pegawai</title>
<link rel="stylesheet" href="css/modern.css">
</head>

<body>

<div class="sidebar">
<a href="data_qr.php">⬅ Kembali</a>
</div>

<div class="main">

<div class="card">
<h2>Edit Data Pegawai</h2>

<form method="POST">

NIP :
<input type="text" name="nip"
value="<?= $d['nip']; ?>">

<br><br>

Nama :
<input type="text" name="nama"
value="<?= $d['nama']; ?>">

<br><br>

<input type="submit" name="update"
value="Update" class="btn">

</form>

<?php

if(isset($_POST['update'])){

$nip=$_POST['nip'];
$nama=$_POST['nama'];

mysqli_query($koneksi,
"UPDATE pegawai_qr SET
nip='$nip',
nama='$nama'
WHERE id='$id'");

echo "<script>
alert('Berhasil Update');
location='data_qr.php';
</script>";
}

?>

</div>

</div>

</body>
</html>