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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    <title>Service Aphrodite Beauty</title>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header text-center">
            <h3>Hapus data Service</h3>
        </div>
        <div class="card-body">
            <?php
                include 'connect.php';

                $id = $_GET['id_service'];
                $query= mysqli_query($connect, "DELETE FROM service WHERE id_service = $id");

                if ($query){
                    echo "<h5 class='card-title text-center'>Data telah dihapus</h5> \n";
                    echo "<a href='service.php' class='btn '>Service</a> \n";
                }else{
                    echo "<h5 class='card-title text-center'>Data gagal dihapus</h5> \n";
                    echo "<a href='service.php' class='btn '>Service</a> \n";
                }
            ?>
</body>
</html>