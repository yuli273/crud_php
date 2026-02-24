<?php
include("../koneksi.php");

if(isset($_POST['simpan'])){

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_barang'];
$merk = $_POST['merk'];
$harga = $_POST['jumlah'];
$jumlah = $_POST['jumlah'];

$sql = "UPDATE barang SET kode_brg='$kode',
nama_barang='$nama', merk='$merk', harga='$harga',
jumlah='$jumlah' WHERE kode_brg=$kode";
$query = mysqli_query($db, $sql);

if($query ){
    header('Location: data-barang.php?status=sukses');
} else{
    header('Location: data-barang.php?status=gagal');
}
} else{
    die("Akses dilarang...!");
}
?>