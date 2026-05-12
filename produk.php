<?php

require_once 'BaseModel.php';

class Produk extends BaseModel {

    private $id;
    private $nama;
    private $harga;
    private $stok;
    private $deskripsi;

    public function __construct() {
        parent::__construct();
    }

    // Getter Setter ID
    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    // Getter Setter Nama
    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    // Getter Setter Harga
    public function getHarga() {
        return $this->harga;
    }

    public function setHarga($harga) {
        $this->harga = $harga;
    }

    // Getter Setter Stok
    public function getStok() {
        return $this->stok;
    }

    public function setStok($stok) {
        $this->stok = $stok;
    }

    // Getter Setter Deskripsi
    public function getDeskripsi() {
        return $this->deskripsi;
    }

    public function setDeskripsi($deskripsi) {
        $this->deskripsi = $deskripsi;
    }

    // Menampilkan semua produk
    public function getAllProduk() {
        return $this->conn->query("SELECT * FROM produk");
    }

    // Ambil produk berdasarkan ID
    public function getProdukById($id) {

        $query = $this->conn->query(
            "SELECT * FROM produk
             WHERE id_produk='$id'"
        );

        return $query->fetch_assoc();
    }

    // Tambah produk
    public function tambahProduk($nama, $harga, $stok, $deskripsi) {

        return $this->conn->query(
            "INSERT INTO produk(nama_produk,harga,stok,deskripsi)
             VALUES('$nama','$harga','$stok','$deskripsi')"
        );
    }

    // Update produk
    public function updateProduk($id, $nama, $harga, $stok, $deskripsi) {

    return $this->conn->query(
        "UPDATE produk SET
         nama_produk='$nama',
         harga='$harga',
         stok='$stok',
         deskripsi='$deskripsi'
         WHERE id_produk='$id'"
    );
}

    // Hapus produk
    public function hapusProduk($id) {

        return $this->conn->query(
            "DELETE FROM produk
             WHERE id_produk='$id'"
        );
    }
}