<?php

// $host = "localhost";
// $user = "root";
// $pass = "";
// $db   = "mindly";

// $conn = mysqli_connect($host, $user, $pass, $db);

// if(!$conn){
//     die("Koneksi gagal : " . mysqli_connect_error());
// }
class koneksi {
    protected $conn;
    public function __construct() {
        $this->conn = mysqli_connect(
            "localhost",
            "root",
            "",
            "mindly"
        );
        if (!$this->conn) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
    }
    public function getConnection() {
        return $this->conn;
    }
}
?>