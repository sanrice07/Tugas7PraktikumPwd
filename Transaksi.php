<?php
require_once "Database.php";

class Transaksi extends Database {

    public function getAll() {
        $sql = "SELECT transaksi.*, mobil.merk, pelanggan.nama
                FROM transaksi
                JOIN mobil ON transaksi.id_mobil = mobil.id_mobil
                JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan";
        return $this->conn->query($sql);
    }

    public function addTransaksi($id_mobil, $id_pelanggan, $tgl_sewa, $tgl_kembali, $total) {
        $sql = "INSERT INTO transaksi (id_mobil, id_pelanggan, tgl_sewa, tgl_kembali, total_bayar)
                VALUES ('$id_mobil', '$id_pelanggan', '$tgl_sewa', '$tgl_kembali', '$total')";
        return $this->conn->query($sql);
    }
}
?>
