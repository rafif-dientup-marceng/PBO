<?php

require_once 'Booking.php';

$booking = new Booking();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id = $booking->simpanBooking(
        $_POST['paket'],
        $_POST['harga'],
        $_POST['tanggal_pilih'],
        $_POST['jam_pilih'],
        $_POST['metode']
    );

    header("Location: invoice.php?id=".$id);
    exit;
}

if(isset($_GET['id'])){

    $data = $booking->getBookingById(
        $_GET['id']
    );

}else{

    header("Location: pesan.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice Booking</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

.box{
    width:600px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

h2{
    color:green;
}

</style>

</head>
<body>

<div class="box">

<h2>✓ Booking Berhasil</h2>

<hr>

<p><b>ID Booking :</b> <?= $data['id']; ?></p>

<p><b>Paket :</b> <?= $data['nama_paket']; ?></p>

<p><b>Tanggal :</b> <?= $data['tanggal']; ?></p>

<p><b>Jam :</b> <?= $data['jam']; ?></p>

<p><b>Metode :</b> <?= $data['metode_pembayaran']; ?></p>

<p>
<b>Total :</b>
Rp <?= number_format($data['harga'],0,',','.'); ?>
</p>

<hr>

<a href="pesan.php">
    Booking Lagi
</a>

</div>

</body>
</html>