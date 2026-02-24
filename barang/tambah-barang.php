<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Barang</title>
</head>
<body>
    <header>
        <h3>From Tambah Barang</h3>
</header>
<form action="proses-tambah-barang.php" method="post">
    <fieldset>
        <p>
            <label for="kode">Kode Barang</label>
            <input type="text" name="kode_brg" placeholder="Kode Barang" />
        </p>
        <p>
            <label for="nama barang">Nama Barang</label>
            <input type="text" name="nama_barang" placeholder="Nama Barang" />
        </p>
        <p>
            <label for="merk">Merk</label>
            <input type="text" name="merk" placeholder="Merk" />
        </p>
        <p>
            <label for="harga">Harga</label>
            <input type="number" name="harga" placeholder="Harga" />
        </p>
        <p>
            <label for="jumlah">Jumlah</label>
            <input type="number" name="jumlah" placeholder="Jumlah" />
        </p>
        <p>
            <input type="submit" value="Tambah" name="tambah">
        </p>
</fieldset>
</form>

</body>
</html>