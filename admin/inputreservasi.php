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
    <title>Reservasi Aphrodite Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<style>
    .btn-reservasi{
        background-color: #96444a;
        color: #ffff;
        height: 35px;
        border: none;
        font-family: fairy-display;
    }.formulir{
      background-color: #fff;
      color: #96444a;
      font-family: fairy-display;
    }.btn-reservasi, .form-control{
        background-color: #c45e6b;
        color: #fff;
        border-radius: 50px;
    }.content-cust{
      box-sizing: border-box;
      width: 1200px;
      height: 600px;
      background-color: white;
      padding: 10px;
      border-radius: 20px;
      box-shadow: 2px 2px 3px 2px #efc7c7;
    }body{
      background-image: url(logo_background.png);
      background-size: 100px;
      background-color: #fff ;
    }
</style>
<body>
  <div class="container mt-4 formulir content-cust rounded-3">
    <div class="formulir rounded-3 ">
      <h2 class="pt-4 text-center">Reservasi</h2>

        <div class="container mt-3">
        <form action="prosesinputreservasi.php" method="post">
        <div class="row m-2">
          <div class="col-md-8">
            <div class="form-group">
              <label for="namacust">Nama:</label>
              <input type="text" class="form-control" id="namacust" name="namacust" required>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="notelp">No. Telepon:</label>
              <input type="number" class="form-control" id="notelp" name="notelp" required>
              <input type="hidden" name="status" value="Dalam antrean">
            </div>
          </div>
        </div>
        <div  class="clas row m-2">
          <div class = "form-group">
            <label for="id_user">id_user</label>
            <select class="form-control" id="id_user" name="id_user" required>
                <option value="">Pilih id_user</option>
                <?php
                include 'connect.php';
                $query = mysqli_query($connect, "SELECT * FROM user");
                while ($data = mysqli_fetch_array($query)){
                ?>  
                <option value="<?=$data['id_user'];?>"><?=$data['username'];?>-<?=$data['id_user'];?></option>
                <?php
                }?>
              </select>
          </div>
        </div>
        <div class="clas row m-2">
        <div class="col-md-12">
            <div class="form-group">
              <label for="id_service">Pelayanan:</label>
              <select class="form-control" id="id_service" name="id_service" required>
                <option value="">Pilih Pelayanan</option>
                <?php
                include 'connect.php';
                $query = mysqli_query($connect, "SELECT * FROM service");
                while ($data = mysqli_fetch_array($query)){
                ?>  
                <option value="<?=$data['id_service'];?>"><?=$data['nama'];?></option>
                <?php
                }?>
              </select>
            </div>
          </div>
        </div>
        <div class="row m-2">
        <div class="col-md-12">
        <div class="form-group">
              <label for="dokter">Dokter:</label>
              <select class="form-control" id="dokter" name="dokter" required>
                <option value="">Pilih Dokter</option>
                <?php
                include 'connect.php';
                $query = mysqli_query($connect, "SELECT * FROM dokter");
                while ($data = mysqli_fetch_array($query)){
                ?>  
                <option value="<?=$data['id_dokter'];?>"><?=$data['namadok'];?></option>
                <?php
                }?>
                </select>
            </div>
          </div>
        </div>
        <div class="row m-2">
          <div class="col-md-6">
          <div class="form-group">
              <label for="waktu">Waktu:</label>
              <select class="form-control" id="waktu" name="waktu" required>
                <option value="">Pilih Waktu</option>
                <option value="09:00">09.00</option>
                <option value="11:00">11.00</option>
                <option value="14:00">14.00</option>
                <option value="16:00">16.00</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="tanggal">Tanggal:</label>
              <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            </div>
          </div>
          <br><br><br><br>
        <div class="class row m-3">
        <button type="submit" class="btn btn-reservasi mb-3">Reservasi</button>
        </div>
        </div>
       
      </form>
      </div>
    </div>
  </div>

</body>
</html>