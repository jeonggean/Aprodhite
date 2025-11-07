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
    <title>Reservasi Aphrodite Beauty</title>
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
      height: 550px;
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
<?php
    include 'connect.php';
    $id=$_GET['id'];
    $query = mysqli_query($connect, "SELECT* FROM reservasi WHERE id =$id");
    $data = mysqli_fetch_array($query);
    ?>
    <div class="container mt-4 formulir content-cust rounded-3">

    <div class="formulir rounded-3">
    <h2 class="pt-4 text-center">Reservasi</h2>

    <div class="container mt-5">
    <form action="prosesreservasi.php" method="post">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="namacust">Nama:</label>
            <input type="text" class="form-control" id="namacust" name="namacust" value = "<?=$data["namacust"];?>">
            <input type="hidden" name = "id" value = "<?=$data["id"];?>" >
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label for="notelp">No. Telepon:</label>
            <input type="text" class="form-control" id="notelp" name="notelp" value = "<?=$data["notelp"];?>" required>
            <input type="hidden" name="id_user" value="<?=$data["id_user"];?>">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="id_service">Pelayanan:</label>
            <select class="form-control" id="id_service" name="id_service" required>
              <?php
                include 'connect.php';
                $query = mysqli_query($connect, "SELECT * FROM service");
                while ($data1 = mysqli_fetch_array($query)){
                ?>  
                <option value="<?=$data1['id_service']?>"<?=$data['id_service'] === $data1['id_service'] ? 'selected' : '';?>><?=$data1['nama']?></option>
                  <?php 
                }?>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label for="tanggal">Tanggal:</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value = "<?=$data["tanggal"];?>">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label for="waktu">Waktu:</label>
            <select name="waktu" id="waktu" class="form-control">
                <option value="09:00" <?=$data['waktu'] === '09:00:00' ? 'selected' : '';?>>09:00</option>
                <option value="11:00" <?=$data['waktu'] === '11:00:00' ? 'selected' : '';?>>11:00</option>
                <option value="14:00" <?=$data['waktu'] === '14:00:00' ? 'selected' : '';?>>14:00</option>
                <option value="16:00" <?=$data['waktu'] === '16:00:00' ? 'selected' : '';?>>16:00</option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label for="dokter">Dokter:</label>
            <select class="form-control" id="dokter" name="dokter" required>
            <?php
                include 'connect.php';
                $query = mysqli_query($connect, "SELECT * FROM dokter");
                while ($data1 = mysqli_fetch_array($query)){
                ?>  
                <option value="<?=$data1['id_dokter']?>"<?=$data['id_dokter'] === $data1['id_dokter'] ? 'selected' : '';?>><?=$data1['namadok']?></option>
                  <?php 
                }?>
            </select>
          </div>
        </div>
        <div class ="form-group" >
            <label for="status">Status Antrean</label>
            <select name="status" id="status" class="form-control">
            <option value="Selesai" <?=$data['status'] === 'Selesai' ? 'selected' : '';?>>Selesai</option>
            <option value="Dalam Antrean"<?=$data['status'] === 'Dalam antrean' ? 'selected' : '';?>>Dalam antrean</option>
            </select>
        </div>
      </div>
      <button type="submit" class="btn btn-reservasi mb-3 form-control">Submit</button>
    </form>
  </div>
  </div>
  </div>
</body>
</html>