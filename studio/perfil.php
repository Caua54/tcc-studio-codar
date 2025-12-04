<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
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
  <title>studio codar</title>
  <!-- loader-->
  <link href="assets/css/pace.min.css" rel="stylesheet"/>
  <script src="assets/js/pace.min.js"></script>
  <!--favicon-->
 <link rel="icon" href="assets/images/Design_sem_nome-removebg-preview.png" type="image/x-icon">
  <!-- Vector CSS -->
  <link href="assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet"/>
  <!-- simplebar CSS-->
  <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet"/>
  <!-- Bootstrap core CSS-->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- animate CSS-->
  <link href="assets/css/animate.css" rel="stylesheet" type="text/css"/>
  <!-- Icons CSS-->
  <link href="assets/css/icons.css" rel="stylesheet" type="text/css"/>
  <!-- Sidebar CSS-->
  <link href="assets/css/sidebar-menu.css" rel="stylesheet"/>
  <!-- Custom Style-->
  <link href="assets/css/app-style.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
  .perfil-container {
    max-width: 600px;
    margin: 30px auto;
    background: #1e1e2d;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 10px #00000055;
    color: white;
    font-family: Arial, Helvetica, sans-serif;
  }

  .perfil-header {
    text-align: center;
    margin-bottom: 30px;
  }

  .perfil-avatar {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    border: 3px solid #225dff;
    object-fit: cover;
    margin-bottom: 10px;
  }

  .btn-editar {
    background: #225dff;
    color: #fff;
    border: none;
    padding: 8px 18px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
    font-size: 14px;
  }
  .btn-editar:hover {
    background: #0f2fad;
  }

  .perfil-info {
    background: #2a2a3c;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
  }

  .perfil-info label {
    font-size: 13px;
    color: #bbbbbb;
  }

  .perfil-info p {
    font-size: 15px;
    margin: 3px 0 10px;
  }

  textarea {
    width: 100%;
    padding: 10px;
    background: #222235;
    border: 1px solid #3b3b5b;
    color: white;
    border-radius: 6px;
    resize: none;
    height: 90px;
  }

  .btn-purple {
    background-color: #225dff;
    color: white;
    width: 100%; /* Makes button fill cell width */
    text-align: center;
    display: block; /* Makes link fill button width */
    margin: 5px 0;
  }

  .btn-purple:hover {
    background-color: #00000041;
    color: white;
    text-decoration: none;
  }
  table {
    width: 100%; /* Makes table fill container width */
  }
  table td {
    padding: 8px;
    width: 33.33%; /* Divides table into 3 equal columns */
  }

body { font-family: Arial, sans-serif; background: #f2f2f2; margin:0; padding:20px; }
    h1 { text-align: center; color: #333; }
    .lista { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .item { background:#fff; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); padding:15px; text-align:center; }
    .item img { width:100%; border-radius:5px; }
    .item h3 { margin:10px 0 5px; color:#222; }
    .item p { color:#555; font-size:0.9em; }
    .item button { margin-top:10px; padding:10px 20px; background:#007BFF; color:#fff; border:none; border-radius:5px; cursor:pointer; }
    .item button:hover { background:#0056b3; }

    .item {
    position: relative;
    overflow: hidden;
  }

  .item img {
    display: block;
    width: 100%;
    height: auto;
  }

  .item .btn-view {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0,0,0,0.5);
    border: 2px solid #fff;
    color: #fff;
    padding: 8px 16px;
    text-transform: uppercase;
    border-radius: 4px;
    opacity: 0;
    transition: opacity 0.3s ease;
    text-decoration: none;
    pointer-events: none;
  }

  .item:hover .btn-view {
    opacity: 1;
    pointer-events: auto;
  }
</style>

</head>

<body class="bg-theme bg-theme1">

<div id="wrapper">

  <!-- SIDEBAR -->
  <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
    <div class="brand-logo">
      <a href="index.php">
        <img src="assets/images/Design_sem_nome-removebg-preview.png" class="logo-icon" style="width: 100px;">
        <h5 class="logo-text">Studio Codar</h5>
      </a>
    </div>

    <?php include '../logar/sidebar.php'; ?>
  </div>
  <!-- END SIDEBAR -->

  <div class="content-wrapper">
    <div class="container-fluid">

      <!-- PERFIL -->
      <div class="perfil-container">

        <div class="perfil-header">
    <?php
        $foto = isset($_SESSION['foto']) && $_SESSION['foto'] != "" 
        ? $_SESSION['foto'] 
        : "assets/images/user.png";
    ?>

   <form action="../uploads/uploads_fotos.php" method="POST" enctype="multipart/form-data" style="text-align:center;">
    
        <img src="<?= $foto ?>" class="perfil-avatar" id="fotoPreview">

        <br><br>

        <input type="file" name="foto" id="fotoInput" style="display:none;" accept="image/*" onchange="trocarFoto(event)">

        <button type="button" class="btn-editar" onclick="document.getElementById('fotoInput').click();">
        Trocar foto
        </button>

        <br><br>

        <button type="submit" class="btn-editar">
        Salvar foto
        </button>

    </form>
</div>

        <div class="perfil-info">
          <label>Nome</label>
          <p><?php echo $_SESSION['nome']; ?></p>

          <label>E-mail</label>
          <p><?php echo $_SESSION['email']; ?></p>
        </div>

        <div class="perfil-info">
          <label>Sobre mim</label>
          <textarea placeholder="Digite algo sobre você..."></textarea>
        </div>

      </div>
      <!-- FIM PERFIL -->

    </div>
  </div>

</div> <!-- FECHA wrapper -->

<script>
function trocarFoto(event) {
  const file = event.target.files[0];
  const reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('fotoPreview').src = e.target.result;
  }
  reader.readAsDataURL(file);
}
</script>

</body>
</html>
