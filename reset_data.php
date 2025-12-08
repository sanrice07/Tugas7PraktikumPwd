<?php
require_once "Database.php";
$db = new Database();

$tableName = 'transaksi'; 
if ($db->truncateTable($tableName)) {
    echo "Tabel $tableName berhasil direset, ID akan mulai dari 1 lagi.";
} else {
    echo "Gagal mereset tabel $tableName.";
}
?>