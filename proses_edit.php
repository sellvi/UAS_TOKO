<?php

require_once 'Produk.php';

$produk = new Produk();

if($produk->updateProduk(
    $_POST['id_produk'],
    $_POST['nama_produk'],
    $_POST['harga'],
    $_POST['stok'],
    $_POST['deskripsi']
)){

    echo "
    <script>

        alert('Data berhasil diupdate');

        window.location='index.php';

    </script>
    ";
}
?>