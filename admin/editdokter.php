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
    <link rel="stylesheet" href="tampil.css"><title>Dokter Aphrodite Beauty</title>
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
      height: 430px;
      background-color: white;
      padding: 10px;
      border-radius: 20px;
      box-shadow: 2px 2px 3px 2px #efc7c7;
    }body{
      background-image: url(logo_background.png);
      background-size: 100px;
      background-repeat: repeat;
      background-color: #fff ;
    }
</style>
<body>
<?php
    include 'connect.php';
    $id=$_GET['id_dokter'];
    $query = mysqli_query($connect, "SELECT* FROM dokter WHERE id_dokter=$id");
    $data = mysqli_fetch_array($query);
    ?>
    <div class = "d-flex justify-content-center align-items-center" style="height: 90vh;">
    <div class="container mt-4 formulir content-cust rounded-3">

    <div class="formulir rounded-3">
    <h2 class="pt-4 text-center">Dokter</h2>

    <div class="container mt-3">
    <form action="proseseditdokter.php" method="post">
      <div class="row">
          <div class="form-group">
            <label for="namadok">Nama:</label>
            <input type="text" class="form-control" id="namadok" name="namadok" value = "<?=$data["namadok"];?>">
            <input type="hidden" name = "id" value = "<?=$data["id_dokter"];?>" >
          </div>
          <div class="form-group">
            <label for="id_service">id_user</label>
            <select class="form-control" id="id_user" name="id_user" required>
              <?php
                include 'connect.php';
                $query = mysqli_query($connect, "SELECT * FROM user");
                while ($data1 = mysqli_fetch_array($query)){
                ?>  
                <option value="<?=$data1['id_user']?>"<?=$data['id_user'] === $data1['id_user'] ? 'selected' : '';?>><?=$data1['id_user']?>-<?=$data1['username']?></option>
                  <?php 
                }?>
            </select>
          </div>
          <div class="form-group">
            <label for="salary">Salary:</label>
            <input type="number" name ="salary" class="form-control" value= "<?=$data["salary"];?>">
          </div>
          <div class="form-group">
          <button type="submit" class="btn btn-reservasi mb-3 form-control" name="submit">Submit</button>
          </div>
    </form>
  </div>
  </div>
  </div>
</body>
</html>