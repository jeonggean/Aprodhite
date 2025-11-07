<?php
        session_start();
        if (!isset($_SESSION["login"])){
          header("Location: login.php");
          exit;
      }?>
        
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="tampil.css"><title>Ganti Password</title>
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
      height: 250px;
      background-color: white;
      width: 500px;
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
<div class = "d-flex justify-content-center align-items-center " style="height: 90vh;">
<div class="formulir rounded-3 content-cust">
  <h2 class="pt-4 text-center">Ganti Password</h2>

    <div class="container mt-3 ">
    <form action="prosesgantipass.php" method="post">
      <div class="row">
        <?php
        include 'connect.php';
        $id= $_GET['id'];
        $query = mysqli_query($connect, "SELECT* FROM user WHERE id_user=$id");
        $data = mysqli_fetch_array($query);
        ?>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" name="password">
            <input type="hidden" name = "id_user" value = "<?=$data["id_user"];?>" >
        </div>
      </div>
      <button type="submit" class="btn btn-reservasi form-control" name = "submit">Submit</button>
    </form>
  </div>
  </div>
  </div>
</body>
</html>