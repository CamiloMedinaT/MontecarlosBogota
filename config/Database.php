<?php
class Database {
    private $host = "localhost";
    private $db_name = "inventario_db";
    private $username = "root";
    private $password = "";
    public $conn;
     public $message = "";

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->exec("set names utf8");
            $this->message = "Conexión exitosa a la base de datos"; // Mensaje de éxito
        } catch (PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>