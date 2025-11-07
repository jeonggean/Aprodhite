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
    <title>Service Aphrodite Beauty</title>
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
    }.btn-input{
        background-color: #96444a;
        color: #ffff;
        height: 35px;
        border: none;
        font-family: fairy-display;
    }.nav-link, .text{
        color: #96444a;
    }.active{
        color: #ffff;
    }
    .footer-custom{
      background-color: #96444a;
      color: #efc7c7;
      font-family: fairy-display;
    } body{
      background-image: url(logo_background.png);
      background-size: 100px;
      background-color: #fff ;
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
          <a class="nav-link " href = "reservasi.php" >Reservasi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Service</a>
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
    <div class="container mt-5">
        <div>
          <br><br>
        
            <table class="table table-danger" border="1px">
              <thead class="table"  >
                <tr>
                  <td colspan="4"><h4 align="center" class = "fw-bold">Service</h4></td>
                </tr>
                    <tr>
                        <td>Id Service</td>
                        <td>Nama</td>
                        <td>Harga</td>
                        <td>Opsi</td>
                    </tr>
                </thead>
                <?php
                include 'connect.php';
                $query=mysqli_query($connect, "SELECT * FROM service");
                while  ($data = mysqli_fetch_array($query)){
                ?>
                <tbody>
                    <tr>
                        <td><?=$data['id_service']?></td>
                        <td><?=$data['nama']?></td>
                        <td><?=$data['harga']?></td>
                        <td><a href="formeditservice.php?id_service=<?=$data['id_service']?>" class="btn btn-primary btn-sm" role="button">Edit</a>
                        <a href="hapusservice.php?id_service=<?=$data['id_service']?>" onclick="return confirm ('Apakah Anda yakin menghapus data <?=$data['nama']?> ?')" class="btn btn-danger btn-sm" role="button">Hapus</a>
                        
                        </td>
                    </tr>
                </tbody>
                <?php
                }
                ?>
            </table>
            <a href="inputservice.php" class="btn btn-input">Input</a> <br>
        </div>
    </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
    -->
  </body>
</html>