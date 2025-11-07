<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <style>
    .form-control{
        background-color: #e3a0a6;
        color: #fff;
        border-radius:50px;
    }
    .content{
        box-sizing: border-box;
        width: 700px;
        height: 450px;
        background: white;
        padding: 15px;
        border-radius: 15px;
        box-shadow: 5px 5px 10px #efc7c7;
    }
    .btn-registrasi{
        background-color: #e3a0a6;
        color: #fff;
        border-radius: 50px;
        width: 100%;
        margin-top: 30px;
        border: none;
        height: 35px;
    } body{
        background-image: url(logo_background.png);
        background-size: 100px;
        background-color: #fff ;
        font-family: fairy-display;
        color: #96444a;
    }
  </style>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="row gap-3 content d-flex align-items-center">
            <div class="col-5">
                <img src="font.png" width="100%" alt="">
            </div>
            <div class="col-6">
                <h2 class="text-center mb-4">Registrasi</h2>
                <?php
                    session_start();
                    if (isset($_SESSION['uname'])){
                        if($_SESSION['uname']){
                        echo "<p style ='color: red; font-style:italic;'>username telah terdaftar</p>";
                         unset($_SESSION['uname']);
                        }
                    }
                    if(isset($_SESSION['pass'])){
                        echo "<p style ='color: red; font-style:italic;'>konfirmasi password salah</p>";
                        unset($_SESSION['pass']);
                    }
                ?>
                <form action="prosesregistrasi.php" method="post">
                    <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password2" name="password2" required>
                    </div>
                    <button type="submit" name="register" class="btn-registrasi">Register</button>
                </form>
                <div class="text-center mt-3">
                    <p>Sudah punya akun? <a href="login.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>