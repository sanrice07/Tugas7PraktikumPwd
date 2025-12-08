<?php
require_once "Database.php";

class Mobil extends Database {

    public function getAll() {
        return $this->conn->query("SELECT * FROM mobil");
    }
    public function add($merk) { 
        $sql = "INSERT INTO mobil (merk) VALUES ('$merk')";
        return $this->conn->query($sql);
    }

    public function getLastId() {
        return $this->conn->insert_id;
    }
}
?>