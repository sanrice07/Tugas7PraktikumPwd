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

    public function getById($id) {
        $sql = "SELECT * FROM transaksi WHERE id_transaksi = $id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    public function addData($id_pelanggan, $id_mobil, $tgl_sewa, $tgl_kembali, $total) {
        $sql = "INSERT INTO transaksi (id_pelanggan, id_mobil, tgl_sewa, tgl_kembali, total_bayar)
                VALUES ('$id_pelanggan', '$id_mobil', '$tgl_sewa', '$tgl_kembali', '$total')";
        return $this->conn->query($sql);
    }

    public function updateData($id, $id_pelanggan, $id_mobil, $tgl_sewa, $tgl_kembali, $total) {
        $sql = "UPDATE transaksi SET
                id_pelanggan = '$id_pelanggan',
                id_mobil = '$id_mobil',
                tgl_sewa = '$tgl_sewa',
                tgl_kembali = '$tgl_kembali',
                total_bayar = '$total'
                WHERE id_transaksi = $id";
        return $this->conn->query($sql);
    }

    public function deleteData($id) {
        $sql = "DELETE FROM transaksi WHERE id_transaksi = $id";
        return $this->conn->query($sql);
    }
}
?>