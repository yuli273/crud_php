<?php
include("../koneksi.php");

if (!isset($_GET['kode_transaksi'])) {
    header('Location: data-transaksi.php');
    exit;
}

$kode = $_GET['kode_transaksi'];

$sql = "SELECT * FROM transaksi WHERE kode_transaksi='$kode'";
$query = mysqli_query($db, $sql);
$transaksi = mysqli_fetch_assoc($query);

if (!$transaksi) {
    die("Data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
</head>
<body>

<h3>Form Edit Transaksi</h3>

<form action="proses-edit-transaksi.php" method="post">
<fieldset>

<input type="hidden" name="kode_transaksi"
       value="<?= $transaksi['kode_transaksi']; ?>">

<p>
    <label>Nama Barang</label>
    <input type="text" name="nama_barang"
           value="<?= $transaksi['nama_barang']; ?>">
</p>

<p>
    <label>Harga</label>
    <input type="number" name="harga"
           value="<?= $transaksi['harga']; ?>">
</p>

<p>
    <label>Jumlah</label>
    <input type="number" name="jumlah"
           value="<?= $transaksi['jumlah']; ?>">
</p>

<p>
    <label>Total Bayar</label>
    <input type="number" name="total_bayar"
           value="<?= $transaksi['total_bayar']; ?>">
</p>

<p>
    <label>Tanggal</label>
    <input type="date" name="tanggal"
           value="<?= $transaksi['tanggal']; ?>">
</p>

<p>
    <input type="submit" value="Simpan" name="simpan">
</p>

</fieldset>
</form>

</body>
</html>