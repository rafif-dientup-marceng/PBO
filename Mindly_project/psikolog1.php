<?php

class Psikolog
{
    // Property
    public $nama;
    public $spesialis;
    public $rating;
    public $foto;
    public $deskripsi;

    // Constructor
    public function __construct($nama, $spesialis, $rating, $foto, $deskripsi)
    {
        $this->nama = $nama;
        $this->spesialis = $spesialis;
        $this->rating = $rating;
        $this->foto = $foto;
        $this->deskripsi = $deskripsi;
    }

    // Method menampilkan card psikolog
    public function tampilkanCard()
    {
        return "
        <div class='card'>

            <img src='{$this->foto}' alt='Psikolog'>

            <div class='card-body'>

                <div class='top'>
                    <h3>{$this->nama}</h3>
                    <span>
                        <i class='fa-solid fa-star'></i> {$this->rating}
                    </span>
                </div>

                <div class='kategori'>
                    {$this->spesialis}
                </div>

                <p>
                    {$this->deskripsi}
                </p>

                <a href='pesan.php' class='btn'>
                    Mulai Pesan
                </a>

            </div>

        </div>
        ";
    }
}

?>