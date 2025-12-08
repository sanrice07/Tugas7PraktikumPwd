<?php
require_once "Transaksi.php";
require_once "Database.php";

$transaksi = new Transaksi();
$db = new Database();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $transaksi->deleteData($id);

    header("Location: index.php");
    exit();
}

if (isset($_GET['reset']) && $_GET['reset'] == 'transaksi') {
    
    if ($db->truncateTable('transaksi')) {
        echo "<script>alert('Tabel transaksi berhasil dikosongkan dan ID direset ke 1.'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal mereset tabel transaksi.'); window.location.href='index.php';</script>";
        exit();
    }
}
header("Location: index.php");
exit();
?>