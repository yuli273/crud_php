<?php
include("../koneksi.php");

if (isset($_POST['simpan'])) {

    $kode = $_POST['kode_transaksi'];
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $total = $_POST['total_bayar'];
    $tanggal = $_POST['tanggal'];

    $sql = "UPDATE transaksi SET
        nama_barang='$nama',
        harga='$harga',
        jumlah='$jumlah',
        total_bayar='$total',
        tanggal='$tanggal'
    WHERE kode_transaksi='$kode'";

    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: data-transaksi.php?status=sukses');
    } else {
        echo "Gagal update: " . mysqli_error($db);
    }

} else {
    die("Akses dilarang...!");
}
?>