
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

require_once 'Produk.php';

$produk = new Produk();

$row = $produk->getProdukById($_GET['id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">🛒 Toko Selvi</a>

        <div class="ms-auto">

            <a href="index.php" class="btn btn-outline-light me-2">
                Home
            </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>
</nav>

<div class="container mt-5">

    <h2>Edit Produk</h2>

    <form action="proses_edit.php" method="POST">

        <input type="hidden"
        name="id_produk"
        value="<?= $row['id_produk']; ?>">

        <input type="text"
        name="nama_produk"
        class="form-control mb-2"
        value="<?= $row['nama_produk']; ?>">

        <input type="number"
        name="harga"
        class="form-control mb-2"
        value="<?= $row['harga']; ?>">

        <input type="number"
        name="stok"
        class="form-control mb-2"
        value="<?= $row['stok']; ?>">

        <textarea
        name="deskripsi"
        class="form-control mb-2"><?= $row['deskripsi']; ?></textarea>

        <button class="btn btn-warning">
            Update
        </button>

    </form>

</div>

</body>
</html>