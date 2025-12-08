<?php
require_once "Database.php";

class Pelanggan extends Database {

    public function getAll() {
        return $this->conn->query("SELECT * FROM pelanggan");
    }
    public function add($nama) {
        $sql = "INSERT INTO pelanggan (nama) VALUES ('$nama')";
        return $this->conn->query($sql);
    }

    public function getLastId() {
        return $this->conn->insert_id;
    }
}
?>