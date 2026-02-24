<?php
include("../koneksi.php");

$sql = "SELECT * FROM barang";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Transaksi</title>
</head>
<body>

<h3>Form Tambah Transaksi</h3>

<form action="proses-tambah-transaksi.php" method="post">
<fieldset>

<p>
    <label>Kode Transaksi:</label>
    <input type="text" name="kode_transaksi" required>
</p>

<p>
    <label>Kode Barang:</label>
    <select name="kode_brg" id="kode-brg" required>
        <option value="" disabled selected>--- Pilih Barang ---</option>

        <?php while($barang = mysqli_fetch_assoc($result)) : ?>
            <option 
                value="<?= $barang['kode_brg']; ?>"
                data-nama="<?= $barang['nama_barang']; ?>"
                data-harga="<?= $barang['harga']; ?>">
                <?= $barang['kode_brg']; ?> - <?= $barang['nama_barang']; ?>
            </option>
        <?php endwhile; ?>

    </select>
</p>

<p>
    <label>Nama Barang:</label>
    <input type="text" id="nama-brg" name="nama_barang" readonly>
</p>

<p>
    <label>Harga Barang:</label>
    <input type="number" id="harga-brg" name="harga" readonly>
</p>

<p>
    <label>Jumlah Pembelian:</label>
    <input type="number" id="jml-brg" name="jumlah" min="1" required>
</p>

<p>
    <label>Total Bayar:</label>
    <input type="number" id="tot-hrg" name="total_bayar" readonly>
</p>

<p>
    <label>Tanggal:</label>
    <input type="date" name="tanggal" required>
</p>

<p>
    <input type="submit" value="Tambah" name="tambah">
</p>

</fieldset>
</form>

<script>

document.getElementById("kode-brg").addEventListener("change", function() {

    let selected = this.options[this.selectedIndex];

    document.getElementById("nama-brg").value = selected.dataset.nama;
    document.getElementById("harga-brg").value = selected.dataset.harga;

    hitungTotal();
});

document.getElementById("jml-brg").addEventListener("input", function() {
    hitungTotal();
});

function hitungTotal() {
    let harga = document.getElementById("harga-brg").value;
    let jumlah = document.getElementById("jml-brg").value;

    if(harga && jumlah){
        document.getElementById("tot-hrg").value = harga * jumlah;
    } else {
        document.getElementById("tot-hrg").value = "";
    }
}

</script>

</body>
</html>