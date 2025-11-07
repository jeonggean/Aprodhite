<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="/praktikum/projectweb/admin/style.css">
  <title>Document</title>
</head>
<body>

<?php
        session_start();
        if (!isset($_SESSION["login"])){
          header("Location: login.php");
          exit;
        }
    if (isset($_POST['submit'])){
        include 'connect.php';

        $password = mysqli_real_escape_string($connect, $_POST['password']);
        ?>
        <div class="container mt-5px">
            <div class="card">
                <div class="card-header text-center">
                    <h3>Ganti Password</h3>
                </div>
                <div class="card-body text-center">
                <?php

                  //enkripsi password
                  $password = password_hash($password, PASSWORD_DEFAULT);
                  $id= $_POST['id_user'];
                  $register = mysqli_query($connect, "UPDATE user SET  password = '$password' WHERE id_user = $id");
                  if ($register){
                      echo "<h5 class='card-title'>Password berhasil diubah</h5> \n";
                      echo "<a href='akun.php' class='btn'>Selesai</a> \n";
                  }else{
                    echo "<h5 class='card-title'>Password berhasil diubah</h5> \n";
                      echo "<a href='akun.php' class='btn'>Selesai</a> \n";
                  }}
                ?>
                </div>
            </div>
        </div>
</body>
</html>