<?php
//cek ada session atau tidak
session_start();
if (!isset($_SESSION["login"])){
  header("Location: login.php");
  exit;
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
    .navbar{
        background-color: #e3a0a6;
        color: #96444a;
        font-family: fairy-display;
    }
    .navbar-brand{
        color: #96444a;
        margin-left: 20px;
        font-family: fairy-display;
    }.nav-link, .text{
        color: #96444a;
        font-family: fairy-display;
    }.table{
      font-family: fairy-display;
    }
    .cust-footer{
      background-color: #efc7c7;
      font-family: fairy-display;
    }.total-harga{
      background-color: #96444a;
    }.jadwal-title{
      background-color:#efc7c7;
      color: #96444a;
      font-family: fairy-display;
    }
    .jadwal{
      background-color: #efc7c7;
      color: #96444a;
      font-family: fairy-display;
    }
    .footer-custom{
      background-color: #96444a;
      color: #efc7c7;
      font-family: fairy-display;
    }.card-jadwal{
          background-color:white;
          border-radius: 20px;
          box-shadow: 2px 1px 3px 2px #E3A0A6;
          font-family: fairy-display;
    }.card-text{
      text-align: right;
      font-family: fairy-display;
    }.card-gambar{
      text-align: right;
      font-family: fairy-display;
      color: #96444a;
      border-color: #fff;
    }.status{
      background-color: #e3a0a6;
      color: #fff;
      border-radius: 10px;
      border: none;
      height: 40px;
      width: 120px;
      margin-left : 50px;
    }body{
      background-image: url(logo_background.png);
      background-size: 100px;
      background-color: #fff ;
    }.ket{
      text-shadow: 
                2px 2px 0px rgba(255, 255, 255, 1),
                -2px -2px 0px rgba(255, 255, 255, 1),
                -2px 2px 0px rgba(255, 255, 255, 1),
                2px -2px 0px rgba(255, 255, 255, 1),
                4px 4px 0px rgba(255, 255, 255, 1),
                -4px -4px 0px rgba(255, 255, 255, 1),
                -4px 4px 0px rgba(255, 255, 255, 1),
                4px -4px 0px rgba(255, 255, 255, 1);
    }.form-control{
        background-color: #c45e6b;
        color: #fff;
        border-radius: 50px;
    }.card-gambar{
      text-align: right;
      font-family: fairy-display;
      color: #96444a;
      border-color: #fff;
    }

    </style>
    </head>
  <body>
  <nav class="navbar navbar-expand-lg ps-5 fixed-top">
    <a class="navbar-brand">Aphrodite Beauty</a>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Tentang Kami</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pelayanan.php">Pelayanan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="reservasi.php">Reservasi</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="akun.php">Akun</a>
        </li>
      </ul>
    </div>
  </nav>

    <div class="container mt-5 pt-5">
        <div>
        <h2 align="center" class ="text fw-bold mb-4 ket">Jadwal Reservasi Anda</h2>
        <?php
        include 'connect.php';
        $id = $_SESSION["id"];
        $result = mysqli_query($connect, "SELECT * FROM reservasi WHERE id_user = '$id' AND status ='Dalam antrean'");
        if (mysqli_num_rows($result) == 0){?>
          <div class="d-flex justify-content-center align-items-center" style="height: 70vh;">
          <div class="card card-gambar" style="width: 18rem;">
            <img src="belum_reservasi.jpg" class="card-img-top">
            <div class="card-body">
              <p class="card-text card-gambar text-center">Anda belum melakukan reservasi</p>
            </div>
          </div>
        </div>
        <?php 
        }else{?>
        <?php
                      include 'connect.php';
                      $id = $_SESSION["id"];
                      $query=mysqli_query($connect, "SELECT r.id, r.namacust, r.notelp, s.nama, s.harga, r.tanggal, r.waktu, r.status, d.namadok
                                                      FROM reservasi r INNER JOIN service s ON r.id_service=s.id_service INNER JOIN dokter d ON r.id_dokter = d.id_dokter WHERE r.id_user = '$id' AND status ='Dalam antrean' " );
                      while  ($data = mysqli_fetch_array($query)){
                  ?>
                  <div class="card card-jadwal m-auto" style="width: 75rem;">
                    <div class="card-body">
                      <div class="text-section">
                        <div class="row">
                          <div class="col-10">
                            <h4 class="card-title"><?=$data['nama']?></h4>
                            <h5 class="card-title"><?=$data['namadok']?></h5>
                            <h6 class="card-title">Rp<?=$data['harga']?></h6>
                          </div>
                          <div class="col-2">
                            <button class="status"><?=$data['status']?></button>
                            <h6 class="card-text pt-2">Tanggal: <?=$data['tanggal']?></h6> 
                            <h6 class="card-text"> Pukul: <?=$data['waktu']?></h6>
                          </div>
                        </div>
                      </div>            
                  </div>
              </div><br>
        <?php
        }}?>  
      </div>
      <div>
        <h2 align="center" class ="text fw-bold mb-4 ket">Riwayat Reservasi Anda</h2>
        <?php
        include 'connect.php';
        $id = $_SESSION["id"];
        $result = mysqli_query($connect, "SELECT * FROM reservasi WHERE id_user = '$id' AND status ='Selesai'");
        if (mysqli_num_rows($result) == 0){?>
          <div class="d-flex justify-content-center align-items-center" style="height: 70vh;">
          <div class="card card-gambar" style="width: 18rem;">
            <img src="belum_reservasi.jpg" class="card-img-top">
            <div class="card-body">
              <p class="card-text card-gambar text-center">Anda belum melakukan reservasi</p>
            </div>
          </div>
        </div>
        <?php 
        }else{?>
        <?php
                      include 'connect.php';
                      $id = $_SESSION["id"];
                      $query=mysqli_query($connect, "SELECT r.id, r.namacust, r.notelp, s.nama, s.harga, r.tanggal, r.waktu, r.status, d.namadok
                                                      FROM reservasi r INNER JOIN service s ON r.id_service=s.id_service INNER JOIN dokter d ON r.id_dokter = d.id_dokter WHERE r.id_user = '$id'AND status ='Selesai' " );
                      while  ($data = mysqli_fetch_array($query)){
                  ?>
                  <div class="card card-jadwal m-auto" style="width: 75rem;">
                    <div class="card-body">
                      <div class="text-section">
                        <div class="row">
                          <div class="col-10">
                            <h4 class="card-title"><?=$data['nama']?></h4>
                            <h5 class="card-title"><?=$data['namadok']?></h5>
                            <h6 class="card-title">Rp<?=$data['harga']?></h6>
                          </div>
                          <div class="col-2">
                            <button class="status"><?=$data['status']?></button>
                            <h6 class="card-text pt-2">Tanggal: <?=$data['tanggal']?></h6> 
                            <h6 class="card-text"> Pukul: <?=$data['waktu']?></h6>
                          </div>
                        </div>
                      </div>            
                  </div>
              </div><br>
        <?php
        }}?>  
        <div class = "button form-group">
      <a href="gantipass.php?id=<?=$_SESSION['id']?>">
        <button type="submit" class="btn center-button btn-gantipass form-control">Ganti password</button>
      </a>
      <br><br>
      <a href="logout.php">
      <button type="submit" class="btn center-button btn-gantipass form-control">Logout</button>
      </a>
    </div>
      </div>
      
    </div>
    
    <div class="footer-custom mt-5">
    <footer class="mt-4 mx-5 pb-5 pt-5">
        <div class="row">
            <div class="col-md-5">
              <div class="text2">
                <h3 class="display-4">Aphrodite Beauty</h3>
                <p>DISTRICT Kwangya Isekai Tower   
                <br>36th & 37th Floor
                <br>Jl. Treasury Kav. 52-53 Kwangya 30090</p>
              </div>
            </div>
            <div class="col-md-4 pt-3">
              <h5 class="text2">Ikuti Kami</h5>
              <div class="mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16" style="color:#efc7c7;">
                  <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-instagram ms-3" viewBox="0 0 16 16" style="color:#efc7c7;">
                  <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-youtube ms-3" viewBox="0 0 16 16" style="color:#efc7c7">
                  <path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z"/>
                </svg>
              </div>
              <div class="mt-4">
                <h5 class="text2 mb-3">Hubungi Kami</h5>
                <div> 
                  <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="currentColor" class="bi bi-telephone-fill me-2" viewBox="0 0 16 16" style="color: #efc7c7;">
                    <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                  </svg>
                  <span class="text2 fs-6">+62 0101010101</span>
                </div>  
                <div class="mt-2">
                  <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="currentColor" class="bi bi-whatsapp me-2" viewBox="0 0 16 16" style="color: #efc7c7;">
                    <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
                  </svg>
                  <span class="text2 fs-6">+62 0202020202</span>
                </div>
              </div>
            </div>
            <div class="col-md-3 mt-4">
                <div class="card">
                    <div class="card-body jadwal-title rounded-1">
                      <h5 class="card-title card-title-custom text-center">Jam Kerja</h5>
                    </div>
                    <div class="list-group list-group-flush text-center jadwal">
                      <div class="py-4">
                        <h5>Senin - Jumat</h5>
                        <h5>09.00 - 18.00</h5>
                      </div>
                    </div>
                  </div>
            </div>
          </div>
        </footer> 
  </body>
</html>