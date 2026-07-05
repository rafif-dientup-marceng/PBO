<?php

require_once 'user.php';
require_once 'logininterface.php';
require_once 'koneksi.php';

class pasien extends user implements logininterface {

    private $conn;

    public function __construct(){

        $database = new koneksi();

        $this->conn = $database->getConnection();
    }

        public function register(){

        $nama = $this->getNama();
        $email = $this->getEmail();
        $password = $this->getPassword();
        $kategori = $this->getKategori();

        $cek = mysqli_query(
            $this->conn,
            "SELECT * FROM users WHERE email='$email'"
        );

        if(mysqli_num_rows($cek) > 0){
            return false;
        }

        return mysqli_query(
            $this->conn,
            "INSERT INTO users(nama,email,password,kategori)
             VALUES('$nama','$email','$password','$kategori')"
        );
    }

    public function login($email, $password){
        $query = mysqli_query(
            $this->conn,
            "SELECT * FROM users WHERE email='$email'"
        );  

        if(mysqli_num_rows($query) > 0){
            $data = mysqli_fetch_assoc($query);
            if(password_verify($password, $data['password'])){
                return $data;
            }
        }
        return false;
    }
}