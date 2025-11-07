<?php
session_start();
if (!isset($_SESSION["login"])){
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Aphrodite Beauty<</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container mt-5px">
    <div class="card">
        <div class="card-header text-center">
            <h3>Input data Reservasi</h3>
        </div>

        <div class="card-body">
        <?php
        include 'connect.php';

        $namacust = $_POST['namacust']; // yang harus ada di variabel post adalah name 
        $notelp = $_POST['notelp'];
        $id_user = $_POST['id_user'];
        $id_service = $_POST['id_service'];
        $tanggal = $_POST['tanggal'];
        $waktu = $_POST['waktu'];
        $dokter = $_POST['dokter'];
        $status = $_POST['status'];

        $query=mysqli_query($connect, "INSERT INTO reservasi
                            VALUES('', '$namacust', '$notelp', '$id_user', '$id_service', '$tanggal', '$waktu', '$dokter', '$status' )") or die(mysqli_error($connect));
        if ($query)
        { echo "<h5 class='card-title text-center'>Reservasi terdaftar</h5> \n";
            if ($_SESSION['id'] == 2){
            echo "<a href='reservasi.php' class='btn '>Reservasi</a>";
            }else{
            echo "<a href='/praktikum/projectweb/user/akun.php' class='btn'>Klik</a>";
            }
        }else{ 
            echo "<h5 class='card-title text-center'>Reservasi terdaftar</h5> \n";
            if ($_SESSION['id'] == 2){
                echo "<a href='reservasi.php' class='btn '>Reservasi</a>";
                }else{
                echo "<a href='/praktikum/projectweb/user/akun.php' class='btn'>Klik</a>";
                }
         }
         ?>
        </div>
    </div>
</div>
</body>
</html>

