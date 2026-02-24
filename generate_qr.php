<?php
require "phpqrcode/qrlib.php";

$nip = $_GET['nip'];

QRcode::png($nip);
?>