<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Data QR Pegawai</title>
<link rel="stylesheet" href="css/modern.css">
</head>

<body>

<div class="sidebar">
<a href="index.php">⬅ Kembali</a>
</div>

<div class="main">

<div class="card">
<h2>Data QR Pegawai</h2>

<table border="1" width="100%">
<tr>
<th>NIP</th>
<th>Nama</th>
<th>QR</th>
<th>Aksi</th>
</tr>

<?php
$data=mysqli_query($koneksi,"SELECT * FROM pegawai_qr");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['nip']; ?></td>
<td><?= $d['nama']; ?></td>
<td><img src="<?= $d['file_qr']; ?>" width="80"></td>

<td>

<a href="edit_qr.php?id=<?= $d['id']; ?>">
<button class="btn">Edit</button>
</a>

<a href="hapus_qr.php?id=<?= $d['id']; ?>"
onclick="return confirm('Yakin Hapus?')">
<button class="btn">Hapus</button>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>