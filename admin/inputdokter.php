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
    <title>Dokter Aphrodite Beauty</title>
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
      height: 400px;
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
      <h2 class="pt-4 text-center">Dokter</h2>
        <div class="container mt-3">
          <form action="prosesinputdokter.php" method="post">
          <div class="row m-2">
            <div class="form-group">
              <label for="namadok">Nama:</label>
              <input type="text" class="form-control" id="namadok" name="namadok" required >
            </div>
          </div>
          <div class="row m-2">
            <div class="form-group">
              <label for="id_user">Id_user</label>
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
          <div class="row m-2">
            <div class="form-group">
              <label for="id_user">Salary </label>
              <input type="number" class="form-control" id="id_user" name="salary" required>
            </div>
          </div>
          <div class="row m-2">
            <div class="form-group">
            <br>
              <button type="submit" class="btn btn-reservasi mb-3 form-control">Submit</button>
            </div>
            </div>
          </form>
        </div>
    </div>
  </div>
  </div>
</body>
</html>