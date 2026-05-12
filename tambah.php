
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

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

    <h2>Tambah Produk</h2>

    <form action="proses_tambah.php" method="POST">

        <input type="text"
        name="nama_produk"
        class="form-control mb-2"
        placeholder="Nama Produk">

        <input type="number"
        name="harga"
        class="form-control mb-2"
        placeholder="Harga">

        <input type="number"
        name="stok"
        class="form-control mb-2"
        placeholder="Stok">

        <textarea
        name="deskripsi"
        class="form-control mb-2"
        placeholder="Deskripsi"></textarea>

        <button class="btn btn-success">
            Simpan
        </button>

    </form>

</div>

</body>
</html>