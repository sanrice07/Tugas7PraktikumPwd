<?php
require_once "Transaksi.php";
require_once "Mobil.php";
require_once "Pelanggan.php";

$transaksi = new Transaksi();
$mobil = new Mobil();
$pelanggan = new Pelanggan();

if (isset($_POST['submit'])) {

    // --- Logika Pelanggan ---
    if (!empty($_POST['pelanggan_manual'])) {
        $namaBaru = $_POST['pelanggan_manual'];
        $pelanggan->add($namaBaru);
        $id_pelanggan = $pelanggan->getLastId();
    } else {
        $id_pelanggan = $_POST['id_pelanggan'];
    }

    // --- Logika Mobil ---
    if (!empty($_POST['mobil_manual'])) {
        $mobilBaru = $_POST['mobil_manual'];
        $mobil->add($mobilBaru);
        $id_mobil = $mobil->getLastId();
    } else {
        $id_mobil = $_POST['id_mobil'];
    }

    $tgl_sewa = $_POST['tgl_sewa'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $total = $_POST['total_bayar'];

    // Memastikan salah satu ID (manual atau select) terisi
    if (!empty($id_pelanggan) && !empty($id_mobil)) {
        $transaksi->addData($id_pelanggan, $id_mobil, $tgl_sewa, $tgl_kembali, $total);
    }

    header("Location: index.php");
    exit();
}

$listMobil = $mobil->getAll();
$listPelanggan = $pelanggan->getAll();
?>

<h2>Tambah Data Transaksi</h2>

<form method="POST">
    </select>
    <br>Pelanggan :
    <input type="text" name="pelanggan_manual">
    <br><br>

    <br>Mobil :
    <input type="text" name="mobil_manual">
    <br><br>

    <label>Tanggal Sewa:</label>
    <input type="date" name="tgl_sewa" required><br><br>

    <label>Tanggal Kembali:</label>
    <input type="date" name="tgl_kembali" required><br><br>

    <label>Total Bayar:</label>
    <input type="number" name="total_bayar" required><br><br>

    <button type="submit" name="submit">Tambah</button>
</form>