<?php
// connection.php

class Database {
    private $servername = "db"; // MySQL container
    private $username = "evercart_user";
    private $password = "password";
    private $database = "evercart";
    public $conn;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->conn = new mysqli(
            $this->servername,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        // Optional: set charset for proper UTF-8 handling
        $this->conn->set_charset("utf8");
    }

    // Optional: safe query execution
    public function query($sql) {
        return $this->conn->query($sql);
    }
}

// Create a global instance for backward compatibility
$connection = new Database();
$conn = $connection->conn; // This keeps all your old files working
