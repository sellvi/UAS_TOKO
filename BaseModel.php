<?php

require_once 'koneksi.php';

class BaseModel extends Koneksi {

    protected $conn;

    public function __construct() {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    // Getter
    public function getConn() {
        return $this->conn;
    }

    // Setter
    public function setConn($conn) {
        $this->conn = $conn;
    }
}