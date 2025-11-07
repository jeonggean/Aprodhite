<?php
session_start();
include 'connect.php';
if (!isset($_SESSION["login"])){
  header("Location: /praktikum/projectweb/user/login.php");
  exit;
}

$id=$_SESSION["id"];
$query = mysqli_query($connect, "SELECT * FROM dokter WHERE id_user = '$id'");
if(mysqli_num_rows($query) == 0){
  header("location: /praktikum/projectweb/user/index.php");
  exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   </head>
   <style>
      body{
        font-family: fairy-display;
        background-image: url(logo_background.png);
        background-size: 100px;
        background-color: #fff;
      }
      .navbar{
        background-color: #e3a0a6;
        color: #96444a;
        font-family: fairy-display;
    }
    .navbar-brand{
        color: #96444a;
        margin-left: 20px;
        font-family: fairy-display;
    }.nav-link, .text{
        color: #96444a;
    }.active{
        color: #ffff;
    }body{
      background-image: url(logo_background.png);
      background-size: 100px;
      background-color: #fff ;
    }.card-gambar{
      text-align: right;
      font-family: fairy-display;
      color: #96444a;
      border-color: #fff;
    }
    </style>
  <body>
  <nav class="navbar navbar-expand-lg ps-5 fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Aphrodite Beauty</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="jadwaldokter.php" >Jadwal</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="salarydokter.php">Salary</a>
        </li>
      </ul>
      <div class="float:right">
        <a href="logout.php">
        <button class="btn btn-outline-light" type="submit">Logout</button>
        </a>
      </div>
    </div>
  </div>
  </nav>

    <div class="container mt-5 pt-5">
      <?php
      include 'connect.php';
      $id = $_SESSION["id"];
      $result = mysqli_query($connect, "SELECT * FROM dokter WHERE id_user='$id'");
      $row = mysqli_fetch_assoc($result);
      $id_dokter = $row['id_dokter'];
      $query= mysqli_query ($connect, "SELECT r.namacust, r.notelp, r.tanggal, r.waktu, r.status, s.nama FROM reservasi r INNER JOIN service s ON r.id_service = s.id_service WHERE r.id_dokter = '$id_dokter' AND r.status = 'Dalam antrean' ORDER BY tanggal");
      if((mysqli_num_rows($query) == 0)){ ?>
      <div class="d-flex justify-content-center align-items-center" style="height: 70vh;">
          <div class="card card-gambar" style="width: 18rem;">
            <img src="belum_reservasi.jpg" class="card-img-top">
            <div class="card-body">
              <p class="card-text card-gambar text-center">Anda belum memiliki jadwal</p>
            </div>
          </div>
        </div>
        <?php 
        }else{?>
        <div>
        <table class="table table-danger" border="1px">
              <thead class= "table-light" >
                <tr>
                  <td colspan="5">
                  <h4 align="center" class ="text fw-bold">Jadwal</h4>
                  </td>
                </tr>
                <tr>
                    <td>Nama Customer</td>
                    <td>No Telepon</td>
                    <td>Jenis Treatment</td>
                    <td>Tanggal</td>
                    <td>Jam</td>
                </tr>
              <?php
                while  ($data = mysqli_fetch_array($query)){
                ?> 
                <tbody>
                    <tr>
                        <td><?=$data['namacust']?></td>
                        <td><?=$data['notelp']?></td>
                        <td><?=$data['nama']?></td>
                        <td><?=$data['tanggal']?></td>
                        <td><?=$data['waktu']?></td>
                    </tr>
                </tbody>
                <?php
                }
            ?> 
        </table>
      </div>
      <?php
      }?>
    </div>  
  </body>
</html>