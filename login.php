<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        session_start();
        if (isset($_SESSION['uname'])){
            echo "<p style ='color: red; font-style:italic;'>username atau password salah</p>";
        }
    ?>
    <form action="proseslogin.php" method="post">
        <h1 align= "center">Login</h1>
        <div class = "form-group">
            <label for="username"> username : </label>
            <input type="text" name = "username" id = "username" class = "form-control">
        </div>
        <div class = "form-group">
            <label for="password">password : </label>
            <input type="password" name ="password" id = "password" class = "form-control" >
        </div>
        <div class = "form-group">
            <button type = "submit" name = "login" class = "form-control btn btn-primary">Login</button>
        </div>
    </form>
</body>
</html>