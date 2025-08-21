<?php

// En una aplicación real, estos valores deberían estar en un archivo .env
define('DB_HOST', 'db');
define('DB_USER', 'user');
define('DB_PASS', 'password');
define('DB_NAME', 'ecommerce');

class Database {
    private $conn;

    public function connect() {
        $this->conn = null;

        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
            $this->conn = new PDO($dsn, DB_USER, DB_PASS);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo 'Connection Error: ' . $e->getMessage();
        }

        return $this->conn;
    }
}
