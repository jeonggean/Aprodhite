<?php
session_start();
include 'connect.php';
    if ( isset($_POST["login"])){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $result = mysqli_query($connect, "SELECT * FROM user WHERE username = '$username'");
        //cek username
        if (mysqli_num_rows($result) == 1){ // mysqli_num_rows menghitung banyaknya baris
            // cek password
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row['password'])){ //password verivy untuk balikin enkripsi
                //set session
                $_SESSION["login"] = true;
                $_SESSION["id"] = $row['id_user'];
                $_SESSION["username"] = $username;
                $id=$_SESSION["id"];
                $query = mysqli_query($connect, "SELECT * FROM dokter WHERE id_user = '$id'");
                if ($username == "admin"){
                    header("Location: /praktikum/projectweb/admin/reservasi.php");
                }
                else if(mysqli_num_rows($query) == 1) {
                    header("Location: /praktikum/projectweb/dokter/jadwaldokter.php");
                }else{
                    header("Location: reservasi.php");
                }
                exit;
            }
        } 
        $_SESSION['error'] = true;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      .form-control{
        background-color: #e3a0a6;
        color: #fff;
        border-radius: 50px;
        }
      .content{
        box-sizing: border-box;
        width: 700px;
        height: 350px;
        background: white;
        padding: 15px;
        border-radius: 15px;
        box-shadow: 5px 5px 10px #efc7c7;
        
        }
        .btn-login{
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
                <h2 class="text-center">Login</h2>
                <form action="" method="post">
                    <?php
                        if (isset($_SESSION['error'])){
                            if($_SESSION['error']){
                            echo "<p style ='color: red; font-style:italic;'>username atau password salah</p>";
                            }
                            unset($_SESSION['error']);
                          }
                    ?>
                        <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" name="login" class="btn-login">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <p>Belum punya akun? <a href="registrasi.php">Register</a></p>
                    </div>
            </div>
        </div>  
    </div>

</body>
</html>