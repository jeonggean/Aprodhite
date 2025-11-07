<?php
session_start();
if (!isset($_SESSION["login"])){
  header("Location: /praktikum/projectweb/user/login.php");
  exit;
}
if ($_SESSION["id"]!=2){
  header("Location: /praktikum/projectweb/user/index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css"><title>Reservasi Aphrodite Beauty</title>
</head>
<body>
<div class="container mt-5px">
    <div class="card">
        <div class="card-header text-center">
            <h3>Edit data Reservasi</h3>
        </div>
        <div class="card-body">
            <?php
                include 'connect.php';
                $id = $_POST['id'];
                $namacust = $_POST['namacust']; // yang harus ada di variabel post adalah name 
                $notelp = $_POST['notelp'];
                $id_user = $_POST['id_user'];
                $id_service = $_POST['id_service'];
                $tanggal = $_POST['tanggal'];
                $waktu = $_POST['waktu'];
                $dokter = $_POST['dokter'];
                $status = $_POST['status'];
                
                $query= mysqli_query($connect, "UPDATE reservasi SET namacust='$namacust',  notelp='$notelp', id_user= '$id_user', id_service= '$id_service', tanggal='$tanggal', waktu='$waktu', id_dokter='$dokter', status = '$status' WHERE id=$id");

                if ($query){
                    echo "<h4 class='card-title text-center'>Data telah diedit</h4> \n";
                    echo "<a href='reservasi.php' class='btn '>Reservasi</a> \n";
                }else{
                    echo "<h5 class='card-title text-center'>Data gagal diedit</h5> \n";
                    echo "<a href='reservasi.php' class='btn '>Reservasi</a> \n";
                }
            ?>
            
        </div>
    </div>
</div>
</body>
</html>