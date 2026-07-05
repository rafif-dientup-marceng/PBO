<?php

require_once 'koneksi.php';

class Booking {

    private $conn;

    public function __construct()
    {
        $db = new koneksi();
        $this->conn = $db->getConnection();
    }

    public function simpanBooking(
        $paket,
        $harga,
        $tanggal,
        $jam,
        $metode
    ){
        mysqli_query(
            $this->conn,
            "INSERT INTO booking(
                nama_paket,
                harga,
                tanggal,
                jam,
                metode_pembayaran
            )
            VALUES(
                '$paket',
                '$harga',
                '$tanggal',
                '$jam',
                '$metode'
            )"
        );

        return mysqli_insert_id($this->conn);
    }

    public function getBookingById($id)
    {
        $query = mysqli_query(
            $this->conn,
            "SELECT * FROM booking
             WHERE id='$id'"
        );

        return mysqli_fetch_assoc($query);
    }
}