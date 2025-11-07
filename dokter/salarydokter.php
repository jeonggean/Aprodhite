<?php
session_start();
include 'connect.php';
if (!isset($_SESSION["login"])){
  header("Location:  /praktikum/projectweb/user/login.php");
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
    }.navbar-brand{
      color: #96444a;
      margin-left: 20px;
      font-family: fairy-display;
    }.nav-link, .text{
      color: #96444a;
      font-family: fairy-display;
    }.table{
      font-family: fairy-display;
    }.card{
      flex-direction: row;
      box-sizing: border-box;
      background-color:white;
      width: 250px;
      height: 500px;
      padding: 10px;
      border-radius: 20px;
      box-shadow: 2px 1px 3px 2px #E3A0A6;
      font-family: fairy-display;
    }.card-body{
      font-size: 28px;
      justify-content: space-between;
      font-family: fairy-display;
    }.container{
      padding-left: 20px;
    }td{
      font-size: 20px;
    }.text{
      text-shadow: 
                2px 2px 0px rgba(255, 255, 255, 1),
                -2px -2px 0px rgba(255, 255, 255, 1),
                -2px 2px 0px rgba(255, 255, 255, 1),
                2px -2px 0px rgba(255, 255, 255, 1),
                4px 4px 0px rgba(255, 255, 255, 1),
                -4px -4px 0px rgba(255, 255, 255, 1),
                -4px 4px 0px rgba(255, 255, 255, 1),
                4px -4px 0px rgba(255, 255, 255, 1);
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
    <h1 align="center" class ="text fw-bold mb-4">Salary</h1>
        <div>
        <div class="container md-auto"></div>
        <div class="card m-auto" style="width: 75rem;">
                <?php
                include 'connect.php';
                $id = $_SESSION["id"];
                $result = mysqli_query($connect, "SELECT * FROM dokter WHERE id_user='$id'");
                $row = mysqli_fetch_assoc($result);
                $id_dokter = $row['id_dokter'];
                $query = mysqli_query($connect, "SELECT  d.namadok, d.salary, count(r.id) AS jml_service  FROM reservasi r INNER JOIN dokter d ON r.id_dokter = d.id_dokter WHERE r.id_dokter = '$id_dokter' AND r.status = 'Selesai'");
                $data = mysqli_fetch_array($query);
                ?> 
          <div class="card-body">
              <h5 class="card-title text-center">Aphrodite Beauty Clinic</h5>
              <h6 class="card-title text-center">DISTRICT Kwangya Isekai Tower 36th & 37th Floor<br>Jl. Treasury Kav. 52-53 Kwangya 30090</h6>
              <div class="text-section">
                <br><h5 class="card-text">To: <?= $row['namadok'] ?> </h5>
                <h5 class="card-text">This is your contribute for us,</h5><br>
              </div>
              <table class="table text-start">
                  <tr>
                    <td>Jumlah Pelayanan</td>
                    <td>:</td>
                    <td><?= $data['jml_service'] ?></td>
                  </tr>
                  <tr>
                    <td>Salary</td>
                    <td>:</td>
                    <td>Rp<?php  echo $data['salary'] * $data['jml_service'];?></td>
                  </tr>
              </table>
              <div class="cta-section text-center">
                <br><br><h5>Thank you for your hard work!</h5>
              </div>
            
          </div>
      </div>
      </div>
      </div>
    </div>  
  </body>
</html>