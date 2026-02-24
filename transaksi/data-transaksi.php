<?php include ("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Data Transaksi</h1>
    <a href="../index.php">kembali</a>
    <br>
    <a href="tambah-transaksi.php">[+] Tambah Transaksi</a>
    <br>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>Kode Transaksi</th>
                <th>Kode Barang</th>
                <th>Nama barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total Bayar</th>
                <th>Tanggal</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM transaksi";
            $query = mysqli_query ($db, $sql);

            while($datatransaksi = mysqli_fetch_array($query)){
                echo "<tr>";

                echo "<td>". $datatransaksi['kode_transaksi']."</td>";
                echo "<td>". $datatransaksi['kode_brg']."</td>";
                echo "<td>". $datatransaksi['nama_barang']."</td>";
                echo "<td>". $datatransaksi['harga']."</td>";
                echo "<td>". $datatransaksi['jumlah']."</td>";
                echo "<td>". $datatransaksi['total_bayar']."</td>";
                echo "<td>". $datatransaksi['tanggal']."</td>";

                echo "<td>";
                echo "<a href='edit-transaksi.php?kode_transaksi=".$datatransaksi['kode_transaksi']."'>Edit</a> | ";
                echo "<a href='hapus-transaksi.php?kode_transaksi=".$datatransaksi['kode_transaksi']."'>Hapus</a>";


                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    <p>Total: <?php echo mysqli_num_rows($query) ?></p>
</body>
</html>