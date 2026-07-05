<?php
// include 'koneksi.php';

// if(isset($_POST['register'])){

//     $nama = mysqli_real_escape_string($conn,$_POST['nama']);
//     $email = mysqli_real_escape_string($conn,$_POST['email']);
//     $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
//     $kategori = mysqli_real_escape_string($conn,$_POST['kategori']);

//     $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

//     if(mysqli_num_rows($cek) > 0){
//         echo "<script>
//                 alert('Email sudah terdaftar');
//               </script>";

//     }else{
//         $simpan = mysqli_query($conn,"
//             INSERT INTO users(nama,email,password,kategori)
//             VALUES('$nama','$email','$password','$kategori')
//         ");

//         if($simpan){
//             echo "<script>
//                     alert('Registrasi berhasil');
//                     window.location='login.php';
//                   </script>";
//         }
//     }
// }

require_once 'pasien.php';

if(isset($_POST['register'])){

    $pasien = new pasien();

    $pasien->setNama($_POST['nama']);
    $pasien->setEmail($_POST['email']);
    $pasien->setPassword($_POST['password']);
    $pasien->setKategori($_POST['kategori']);

    if($pasien->register()){

        echo "<script>
                alert('Registrasi berhasil');
                window.location='login.php';
              </script>";

    }else{

        echo "<script>
                alert('Registrasi gagal');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi - Mindly</title>
<link rel="stylesheet" href="logreg.css">
</head>
<body>

<div class="container reverse">

    <div class="left-section">

        <div class="form-card">

            <h1>Registrasi</h1>

            <a href="login.html" class="link">
                Sudah punya akun ? Klik Disini
            </a>

            <form method="POST" action="">

            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Kategori</label>
            <select name="kategori">
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Pelajar">Pelajar</option>
                <option value="Karyawan">Karyawan</option>
                <option value="Umum">Umum</option>
            </select>
               <button type="submit" name="register">Registrasi</button>
            </form>
        </div>
    </div>

    <div class="right-section">

        <h1 class="logo">MINDLY</h1>

        <img src="images/meditasi.png" alt="Meditasi" class="illustration">

        <h2>
            Membantu mengatasi <br>
            masalah <span>kesehatan</span><br>
            <span>mental</span> anda.
        </h2>

    </div>

</div>

</body>
</html>