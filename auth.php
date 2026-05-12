<?php

require_once 'BaseModel.php';

class Auth extends BaseModel {

    private $username;
    private $password;

    public function __construct() {
        parent::__construct();
    }

    // Getter Setter Username
    public function getUsername() {
        return $this->username;
    }

    public function setUsername($username) {
        $this->username = $username;
    }

    // Getter Setter Password
    public function getPassword() {
        return $this->password;
    }

    public function setPassword($password) {
        $this->password = $password;
    }

    // Method Login
    public function login($username, $password) {

        $query = $this->conn->query(
            "SELECT * FROM admin
             WHERE username='$username'
             AND password='$password'"
        );

        return $query->num_rows > 0;
    }
}