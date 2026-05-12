<?php
require_once 'Produk.php';

$produk = new Produk();

if($produk->tambahProduk(
    $_POST['nama_produk'],
    $_POST['harga'],
    $_POST['stok'],
    $_POST['deskripsi'])){

    echo "
    <script>

        alert('Data berhasil ditambahkan');

        window.location='index.php';

    </script>
    ";
}
?>