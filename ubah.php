<?php
require_once "Transaksi.php";
require_once "Pelanggan.php";
require_once "Mobil.php";

$t  = new Transaksi();
$p  = new Pelanggan();
$m  = new Mobil();

$data          = $t->getById($_GET['id']);
$listPelanggan = $p->getAll();
$listMobil     = $m->getAll();

if (isset($_POST['submit'])) {

    $id = $_POST['id'];
    
    // --- Logika Pelanggan ---
    if (!empty($_POST['pelanggan_manual'])) {
        $namaBaru = $_POST['pelanggan_manual'];
        $p->add($namaBaru); // Hanya satu parameter
        $id_pelanggan = $p->getLastId();
    } else {
        $id_pelanggan = $_POST['id_pelanggan'];
    }

    // --- Logika Mobil ---
    if (!empty($_POST['mobil_manual'])) {
        $mobilBaru = $_POST['mobil_manual'];
        $m->add($mobilBaru); // Hanya satu parameter
        $id_mobil = $m->getLastId();
    } else {
        $id_mobil = $_POST['id_mobil'];
    }

    // PENTING: Urutan parameter harus: id, id_pelanggan, id_mobil, ...
    $t->updateData(
        $id,
        $id_pelanggan, // Urutan 1: id_pelanggan
        $id_mobil,     // Urutan 2: id_mobil
        $_POST['tgl_sewa'],
        $_POST['tgl_kembali'],
        $_POST['total_bayar']
    );

    header("Location: index.php");
    exit;
}
?>

<form method="POST">

    <input type="hidden" name="id" value="<?= $data['id_transaksi'] ?>">

    <br>Pelanggan :
    <input type="text" name="pelanggan_manual">

    <br><br>

    <br>Mobil :
    <input type="text" name="mobil_manual">

    <br><br>

    <label>Tanggal Sewa</label>
    <input type="date" name="tgl_sewa" value="<?= $data['tgl_sewa'] ?>">

    <label>Tanggal Kembali</label>
    <input type="date" name="tgl_kembali" value="<?= $data['tgl_kembali'] ?>">

    <label>Total Bayar</label>
    <input type="number" name="total_bayar" value="<?= $data['total_bayar'] ?>">

    <button type="submit" name="submit">Simpan Perubahan</button>
</form>