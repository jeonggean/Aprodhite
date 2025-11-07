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
    <title>Service Aphrodite Beauty</title>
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
    }.btn-service, .form-control{
        background-color: #c45e6b;
        color: #fff;
        border-radius: 50px;
    }.content-cust{
      box-sizing: border-box;
      width: 1200px;
      height: 350px;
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
  <div class = "d-flex justify-content-center align-items-center" style="height: 90vh;">
  <div class="container mt-4 formulir content-cust rounded-3 ">
    <div class="formulir rounded-3">
      <h2 class="pt-4 text-center">Service</h2>
        <div class="container mt-3">
          <form action="prosesinputservice.php" method="post">
            <div class="form-group">
              <label for="nama">Nama:</label>
              <input type="text" class="form-control" id="namacust" name="nama" required>
            </div>
            <div class="form-group">
              <label for="salary">Harga </label>
              <input type="number" class="form-control" id="salary" name="harga" required>
            </div>
            <br><br>
              <button type="submit" class="btn btn-reservasi mb-3 form-control">Submit</button>
          </form>
        </div>
    </div>
  </div>
  </div>
</body>
</html>