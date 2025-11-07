<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="/praktikum/projectweb/admin/style.css">
    <title>Registrasi</title>
</head>
<body>
<?php
include 'connect.php';
session_start();
$username = strtolower( $_POST['username']);
$password = mysqli_real_escape_string($connect, $_POST['password']);
$password2 = mysqli_real_escape_string($connect, $_POST['password2']);

//cek ketersediaan username
$result = mysqli_query($connect, "SELECT username FROM user WHERE username = '$username'");
if (mysqli_fetch_array($result)){
    $_SESSION['uname'] = true ;
    header("location: registrasi.php");
    return false;
}

if ($password != $password2){
    $_SESSION['pass'] = true ;
    header("location: registrasi.php");
    return false;
}

//enkripsi password
$password = password_hash($password, PASSWORD_DEFAULT);?>
<div class="container mt-5px">
    <div class="card">
        <div class="card-header text-center">
            <h3>Registrasi</h3>
        </div>
        <div class="card-body">
        <?php 
        $query=mysqli_query($connect, "INSERT INTO user
                            VALUES('', '$username', '$password')") or die(mysqli_error($connect));
        if ($query)
        {echo "<h5 class='card-title'>Data telah diinput</h5> \n";
            if (isset($_SESSION['id'])&&($_SESSION['id']==2)){
            echo "<a href='/praktikum/projectweb/admin/user.php' class='btn '>User</a>";
            }else{
            echo "<a href='login.php' class='btn '>Login</a>";
            }
        }else{ 
            echo "<h5 class='card-title'>Data gagal diinput</h5> \n";
            if (isset($_SESSION['id'])&&($_SESSION['id']==2)){
                echo "<a href='/praktikum/projectweb/admin/user.php' class='btn '>User</a>";
            }else{
            echo "<a href='login.php' class='btn btn-primary'>Login</a>";
            }
         }
        ?>
        </div>
</div>
</div>
</body>
</html>