
<?php
require_once 'Produk.php';

$produk = new Produk();

$produk->hapusProduk($_GET['id']);

header("Location: index.php");
?>