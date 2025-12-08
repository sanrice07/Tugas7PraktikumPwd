<?php
require_once "Transaksi.php";

$t = new Transaksi();

$id_mobil = $_POST['id_mobil'];
$id_pelanggan = $_POST['id_pelanggan'];
$tgl_sewa = $_POST['tgl_sewa'];
$tgl_kembali = $_POST['tgl_kembali'];
$total = $_POST['total'];

$t->addData($id_pelanggan, $id_mobil, $tgl_sewa, $tgl_kembali, $total); 

header("Location: index.php");
exit;
?>