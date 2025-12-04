<?php
session_start();
include __DIR__ . '/../config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM register WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($senha, $user['senha'])) {

            // >>> CORREÇÃO AQUI <<<
            $_SESSION['id']    = $user['id'];
            $_SESSION['nome']  = $user['nome'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['foto']  = $user['foto'];   // <-- ADICIONA AQUI

            header("Location: /STUDIOCODAR/studio/index.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Senha incorreta!</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Usuário não encontrado!</div>";
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <meta name="description" content=""/>
  <meta name="author" content=""/>
  <title>criar uma conta</title>
  <!-- loader-->
  <link href="assets/css/pace.min.css" rel="stylesheet"/>
  <script src="assets/js/pace.min.js"></script>
  <!--favicon-->
  <link rel="icon" href="assets/images/Design_sem_nome-removebg-preview.png" type="image/x-icon">
  <!-- Bootstrap core CSS-->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- animate CSS-->
  <link href="assets/css/animate.css" rel="stylesheet" type="text/css"/>
  <!-- Icons CSS-->
  <link href="assets/css/icons.css" rel="stylesheet" type="text/css"/>
  <!-- Custom Style-->
  <link href="assets/css/app-style.css" rel="stylesheet"/>
    
          </head>

          <body class="bg-theme bg-theme1">

          <!-- start loader -->
          <div id="pageloader-overlay" class="visible incoming"><div class="loader-wrapper-outer"><div class="loader-wrapper-inner" ><div class="loader"></div></div></div></div>
          <!-- end loader -->

          <!-- Start wrapper-->
          <div id="wrapper">

          <div class="card card-authentication1 mx-auto my-4">
          <div class="card-body">
          <div class="card-content p-2">
          <div class="text-center">
          <img src="assets/images/Design_sem_nome-removebg-preview.png" alt="logo icon" class="logo-img">
          </div>

          <div class="card-title text-uppercase text-center py-3">Entrar</div>
         <form action="login.php" method="post">
          <div class="form-group">
          </div>

          <div class="form-group">
          <label for="exampleInputEmailId" class="sr-only">Email</label>
          <div class="position-relative has-icon-right">
          <input type="text" id="exampleInputEmailId" name="email" class="form-control input-shadow" placeholder="Seu Email">
          <div class="form-control-position">
          <i class="icon-envelope-open"></i>
          </div>
          </div>
          </div>

          <div class="form-group">
          <label for="exampleInputPassword" class="sr-only">Senha</label>
          <div class="position-relative has-icon-right">
          <input type="password" id="exampleInputPassword" name="senha" class="form-control input-shadow" placeholder="Sua Senha">
          <div class="form-control-position">
          <i class="icon-lock"></i>
          </div>
          </div>
          </div>
          
          <div class="form-group">
          <div class="icheck-material-white">
          <input type="checkbox" id="user-checkbox" checked="" />
          <label for="user-checkbox">Concordo com os Termos e Condições</label>
          </div>
          </div>
          
          <button type="submit" class="btn btn-light btn-block waves-effect waves-light">Entrar</button>
          <div class="card-footer text-center py-3">
          <p class="text-warning mb-0">Não tem conta? <a href="register.php"> Crie agora</a></p>
          </div>
     
          <div class="card-footer text-center py-3">
          <p class="text-warning mb-0">ou então<a href="/studiocodar/studio/index.php"> Continuar sem conta</a></p>
          </div>
          </div>
          
          <div class="form-row mt-4">
          <div class="form-group mb-0 col-6">
          <button type="button" class="btn btn-light btn-block"><i class="fa fa-facebook-square"></i> Facebook</button>
          </div>

          <div class="form-group mb-0 col-6 text-right">
          <button type="button" class="btn btn-light btn-block"><i class="fa fa-twitter-square"></i> Twitter</button>
          </div>
          </div>
        
          </form>
          </div>
          </div>
          </div>
      
          <!--Start Back To Top Button-->
          <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
          <!--End Back To Top Button-->
    
          <!--start color switcher-->
          <div class="right-sidebar">
          <div class="switcher-icon">
          <i class="zmdi zmdi-settings zmdi-hc-spin"></i>
          </div>

          <div class="right-sidebar-content">
          <p class="mb-0">Gaussion Texture</p>

          <hr>
          <ul class="switcher">
          <li id="theme1"></li>
          <li id="theme2"></li>
          <li id="theme3"></li>
          <li id="theme4"></li>
          <li id="theme5"></li>
          <li id="theme6"></li>
          </ul>

          <p class="mb-0">Gradient Background</p>
      
          <hr>
        
        <ul class="switcher">
          <li id="theme7"></li>
          <li id="theme8"></li>
          <li id="theme9"></li>
          <li id="theme10"></li>
          <li id="theme11"></li>
          <li id="theme12"></li>
          <li id="theme13"></li>
          <li id="theme14"></li>
          <li id="theme15"></li>
        </ul>
        
        </div>
        </div>
        <!--end color switcher-->
    
        </div><!--wrapper-->
    
        <!-- Bootstrap core JavaScript-->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
    
        <!-- sidebar-menu js -->
        <script src="assets/js/sidebar-menu.js"></script>
    
        <!-- Custom scripts -->
        <script src="assets/js/app-script.js"></script>
    
        </body>
  </html>
