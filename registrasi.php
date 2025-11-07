<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Form</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .form-control{
        background-color: #e3a0a6;
        color: #fff;
        border-radius: 50px;
      }.body {
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
    }.login-container {
        width: 500px;
        margin-top: 50px;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .login-container h2 {
        text-align: center;
    }
    .login-container button {
        background-color: #e3a0a6;
        color: #fff;
        border-radius: 50px;
        width: 100%;
        margin-top: 30px;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="login-container m-auto">
          <h2 class="text-center mb-4">Registrasi</h2>
          <?php
          session_start();
          if (isset($_SESSION['uname'])){
            echo "<p style ='color: red; font-style:italic;'>username telah terdaftar</p>";
          }

          if(isset($_SESSION['pass'])){
            echo "<p style ='color: red; font-style:italic;'>konfirmasi password salah</p>";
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
            <button type="submit" name="register" class="btn-block">Register</button>
          </form>
    </div>
  </div>
</body>
</html>
