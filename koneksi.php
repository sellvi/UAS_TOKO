<?php

class Koneksi {

    protected $conn;

    public function __construct() {
        $this->conn = new mysqli(
            "localhost",
            "root",
            "",
            "db_toko"
        );
    }

    public function getConnection() {
        return $this->conn;
    }
}