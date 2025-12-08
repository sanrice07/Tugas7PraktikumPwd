<?php
require_once "Transaksi.php";
$transaksi = new Transaksi();
$data = $transaksi->getAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }

        th {
            background: #2b7cff;
            color: white;
            padding: 12px;
            font-size: 16px;
        }

        td {
            padding: 10px;
            font-size: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #f0f8ff;
        }
    </style>
</head>
<body>

<h2>Data Transaksi Rental Mobil Ikhsan Amiinn</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Pelanggan</th>
        <th>Mobil</th>
        <th>Tanggal Sewa</th>
        <th>Tanggal Kembali</th>
        <th>Total Bayar</th>
        <th>Edit</th>
    </tr>
<?php while($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['id_transaksi'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['tgl_sewa'] ?></td>
        <td><?= $row['tgl_kembali'] ?></td>
        <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
<td>
    <a href="ubah.php?id=<?= $row['id_transaksi'] ?>" 
       style="padding:5px 10px; background:#0066ff; color:white; border-radius:5px; text-decoration:none;">Ubah</a>

   <a href="hapus.php?id=<?= $row['id_transaksi'] ?>" 
   onclick="return confirm('Yakin ingin menghapus data ini?')" 
   style="padding:5px 10px; background:red; color:white; border-radius:5px; text-decoration:none;">
   Hapus
</a>

    <?php } ?>
</table>

<!-- Tombol tambah -->
<div style="width:100%; text-align:center; margin-top:20px;">
    <a href="tambah.php" 
       style="
            padding:10px 20px;
            background:#0066ff;
            color:white;
            text-decoration:none;
            border-radius:6px;
            font-size:16px;
            display:inline-block;
        ">
        + Tambah Data
    </a>
</div>



</body>
</html>
