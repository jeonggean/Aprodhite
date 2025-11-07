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

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="tugas1/tampil.css">
    <title>Reservasi Aphrodite Beauty</title>
    <style>
      body{
        font-family: fairy-display;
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
    }.btn-input{
        background-color: #96444a;
        color: #ffff;
        height: 35px;
        border: none;
        font-family: fairy-display;
    }
    </style>
  </head>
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
          <a class="nav-link active" aria-current="page" href="#">Reservasi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="service.php">Service</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href = "user.php">User</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href = "dokter.php">Dokter</a>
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
  <br><br>
    <div class="container mt-5">
        <div>
        
            <table class="table table-danger" border="1px">
                <thead class="table">
                  <tr>
                  <td colspan= "10"><h4 align="center" class = "fw-bold">Reservasi</h4></td></tr>
                    <tr>
                        <td>Id Reservasi</td>
                        <td>Nama</td>
                        <td>No. Telp</td>
                        <td>Id Service</td>
                        <td>Id User</td>
                        <td>Tanggal</td>
                        <td>Jam</td>
                        <td>Id Dokter</td>
                        <td>Status</td>
                        <td>Opsi</td>
                    </tr>
                </thead>
                <?php
                include 'connect.php';
                $query=mysqli_query ($connect, "SELECT * FROM reservasi");
                while  ($data = mysqli_fetch_array($query)){
                ?>
                <tbody>
                    <tr>
                        <td><?=$data['id']?></td>
                        <td><?=$data['namacust']?></td>
                        <td><?=$data['notelp']?></td>
                        <td><?=$data['id_service']?></td>
                        <td><?=$data['id_user']?></td>
                        <td><?=$data['tanggal']?></td>
                        <td><?=$data['waktu']?></td>
                        <td><?=$data['id_dokter']?></td>
                        <td><?=$data['status']?></td>
                        <td><a href="formeditreservasi.php?id=<?=$data['id'];?>" class="btn btn-primary btn-sm" role="button">Edit</a>
                        <a href="hapusreservasi.php?id=<?=$data['id'];?>" onclick="return confirm ('Apakah Anda yakin menghapus data id_reservasi = <?=$data['id']?> ?')" class="btn btn-danger btn-sm" role="button"> Hapus</a></td>
                    </tr>
                </tbody>
                <?php
                }?>
            </table>
            <a href="inputreservasi.php" class="btn btn-input">Input</a> 
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
  </body>
</html>