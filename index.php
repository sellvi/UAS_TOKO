
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

require_once 'Produk.php';

$produk = new Produk();
$data = $produk->getAllProduk();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>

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

    <h2 class="text-center mb-4">
        Data Produk
    </h2>

    <a href="tambah.php" class="btn btn-primary mb-3">
        + Tambah Produk
    </a>

    <table class="table table-bordered text-center">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        while($row = mysqli_fetch_assoc($data)) :
        ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_produk']; ?></td>

                <td>
                    Rp <?= number_format(
                        $row['harga'],
                        0,
                        ',',
                        '.'
                    ); ?>
                </td>

                <td><?= $row['stok']; ?></td>

                <td><?= $row['deskripsi']; ?></td>

                <td>

                    <a href="edit.php?id=<?= $row['id_produk']; ?>"
                    class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $row['id_produk']; ?>"
                    class="btn btn-danger btn-sm">
                        Hapus
                    </a>

                </td>
            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

</body>
</html>