<?php
// session_start();
// include 'koneksi.php';

// if(isset($_POST['login'])){

//     $email = $_POST['email'];
//     $password = $_POST['password'];

//     $query = mysqli_query($conn,
//         "SELECT * FROM users WHERE email='$email'"
//     );

//     if(mysqli_num_rows($query) > 0){

//         $data = mysqli_fetch_assoc($query);

//         if(password_verify($password, $data['password'])){

//             $_SESSION['id'] = $data['id'];
//             $_SESSION['nama'] = $data['nama'];

//             header("Location: index.php");
//             exit;

//         }else{

//             echo "<script>
//                     alert('Password salah');
//                   </script>";
//         }

//     }else{

//         echo "<script>
//                 alert('Email tidak ditemukan');
//               </script>";
//     }
// }

session_start();

require_once 'pasien.php';

if(isset($_POST['login'])){

    $pasien = new pasien();

    $hasil = $pasien->login(
        $_POST['email'],
        $_POST['password']
    );

    if($hasil){

        $_SESSION['id'] = $hasil['id'];
        $_SESSION['nama'] = $hasil['nama'];

        header("Location:index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Mindly</title>
<link rel="stylesheet" href="logreg.css">
</head>
<body>

<div class="container">

    <div class="left-section">
        <h1 class="logo">MINDLY</h1>

        <img src="images/konsultasi.png" alt="Konsultasi" class="illustration">

        <h2>
            Membantu mengatasi <br>
            masalah <span>kesehatan</span><br>
            <span>mental</span> anda.
        </h2>
    </div>

    <div class="right-section">

        <div class="form-card">

            <h1>Login</h1>

            <a href="register.html" class="link">
                Login dengan akun anda
            </a>

            <form action="#" method="POST">

                <label>Email</label>
                <input type="email" name="email" placeholder="email@gmail.com">

                <label>Password</label>
                <input type="password" name="password" placeholder="********">

                <a href="#" class="forgot">
                    Lupa Password ?
                </a>

                <button type="submit" name="login">
                    Login
                </button>
            </form>

            <p class="register-text">
                Buat akun baru anda
            </p>

            <a href="register.php" class="btn-register">
                Registrasi
            </a>

        </div>

    </div>

</div>

</body>
</html>