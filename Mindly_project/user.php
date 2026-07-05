<?php

abstract class user {

    private $nama;
    private $email;
    private $password;
    private $kategori;

    public function setNama($nama){
        $this->nama = $nama;
    }

    public function getNama(){
        return $this->nama;
    }

    public function setEmail($email){
        $this->email = $email;
    }

    public function getEmail(){
        return $this->email;
    }

    public function setPassword($password){
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getPassword(){
        return $this->password;
    }

    public function setKategori($kategori){
        $this->kategori = $kategori;
    }
    public function getKategori(){
        return $this->kategori;
    }
}
