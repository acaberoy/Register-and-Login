<?php

class Database {
    private $host = "localhost";
    private $db_name = "AUTH_LOGIN_db";
    private $username = "root";
    private $password = "";
    public $conn;   



    public function connect () {
        try {
            $this ->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
            $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        }
    catch (PDOException $exception) {
            echo "Connection Error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}



?>