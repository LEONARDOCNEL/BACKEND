<?php
class Database {
    // CREDENCIALES BYETHOST (PRODUCCIÓN)
    private $host = "sql208.byethost6.com";
    private $db_name = "b6_40404866_backyfront";
    private $username = "b6_40404866";
    private $password = "17022005";
    
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>