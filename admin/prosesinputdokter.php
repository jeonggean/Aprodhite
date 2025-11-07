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
    <link rel="stylesheet" href="style.css"><title>Dokter Aphrodite Beauty</title>
</head>
<body>
<div class="container mt-5px">
    <div class="card">
        <div class="card-header text-center">
            <h3>Input Data Dokter</h3>
        </div>
        <div class="card-body text-center">
            <?php
                include("connect.php");

                $namadok = $_POST['namadok'];
                $salary = $_POST['salary'];
                $id_user = $_POST['id_user'];
                 // yang harus ada di variabel post adalah name 
    
                $query=mysqli_query($connect, "INSERT INTO dokter
                                    VALUES('', '$namadok', '$salary', '$id_user' )") or die(mysqli_error($connect));
                if ($query){
                    echo "<h5 class='card-title text-center'>Data telah diinput</h5> \n";
                    echo "<a href='dokter.php' class='btn'>Dokter</a> \n";
                }else{
                    echo "<h5 class='card-title text-center'>Data telah diinput</h5> \n";
                    echo "<a href='dokter.php' class='btn'>Dokter</a> \n";
                }
            ?>
            
        </div>
        </div>
</body>
</html>