<!DOCTYPE html>
<html>
<head>
    <title>Pesan Konsultasi</title>
    <link rel="stylesheet" href="pesan.css">
</head>

<body>

<div class="paket-card"
onclick="pilihPaket('Sesi Dasar',50000)">

    <h3>Sesi Dasar</h3>
    <h2>Rp 50rb</h2>

</div>

<div class="paket-card"
onclick="pilihPaket('Sesi Interaktif',150000)">

    <h3>Sesi Interaktif</h3>
    <h2>Rp 150rb</h2>

</div>

<div class="paket-card"
onclick="pilihPaket('Sesi Komprehensif',200000)">

    <h3>Sesi Komprehensif</h3>
    <h2>Rp 200rb</h2>
0ewsza

</div>

<input
type="date"
id="tanggal"
onchange="pilihTanggal()">

<button type="button"
onclick="pilihJam('09:00')">
09:00
</button>

<button type="button"
onclick="pilihJam('11:00')">
11:00
</button>

<button type="button"
onclick="pilihJam('14:30')">
14:30
</button>

<button type="button"
onclick="pilihJam('19:00')">
19:00
</button>

<label>
<input
type="radio"
name="pay"
value="BCA Virtual Account">

BCA Virtual Account
</label>

<label>
<input
type="radio"
name="pay"
value="DANA">

DANA
</label>

<label>
<input
type="radio"
name="pay"
value="ShopeePay">

ShopeePay
</label>

<div class="summary">

    <p>
        Paket :
        <span id="infoPaket">
            Belum dipilih
        </span>
    </p>

    <p>
        Tanggal :
        <span id="infoTanggal">
            -
        </span>
    </p>

    <p>
        Jam :
        <span id="infoJam">
            -
        </span>
    </p>

    <p>
        Total :
        <span id="infoHarga">
            Rp0
        </span>
    </p>

</div>

<h2>Booking Konsultasi</h2>

<form action="invoice.php" method="POST">

    <input type="hidden" name="paket" id="paket">
    <input type="hidden" name="harga" id="harga">
    <input type="hidden" name="tanggal_pilih" id="tanggal_pilih">
    <input type="hidden" name="jam_pilih" id="jam_pilih">
    <input type="hidden" name="metode" id="metode">

    <button type="submit" class="confirm">
        Konfirmasi Jadwal
    </button>

</form>

<script>

function pilihPaket(nama,harga){

    document.getElementById("paket").value = nama;
    document.getElementById("harga").value = harga;

    document.getElementById("infoPaket").innerHTML = nama;

    document.getElementById("infoHarga").innerHTML =
    "Rp " + harga.toLocaleString('id-ID');
}

function pilihTanggal(){

    let tanggal =
    document.getElementById("tanggal").value;

    document.getElementById(
    "tanggal_pilih").value = tanggal;

    document.getElementById(
    "infoTanggal").innerHTML = tanggal;
}

function pilihJam(jam){

    document.getElementById(
    "jam_pilih").value = jam;

    document.getElementById(
    "infoJam").innerHTML = jam;
}

document.querySelectorAll(
'input[name="pay"]'
).forEach(function(item){

    item.addEventListener(
    'change',

    function(){

        document.getElementById(
        "metode").value =
        this.value;
    });
});

</script>

</body>
</html>