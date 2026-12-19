
<?php

class Database {

    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "library";

    public function connect() {

        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        $conn->set_charset("utf8mb4");

        return $conn;
    }
}

$db = new Database();
$conn = $db->connect();
