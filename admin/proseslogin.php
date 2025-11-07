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
                    header("Location: reservasi.php");
                }
                else if(mysqli_num_rows($query) == 1) {
                    header("Location: jadwal.php");
                }else{
                    header("Location: inputreservasi.php");
                }
                exit;
            }
        } 
        $_SESSION['error'] = true;
    }
?>