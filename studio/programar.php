<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <meta name="description" content=""/>
  <meta name="author" content=""/>
  <title>Studio Codar - Programar</title>
  <!-- loader-->
  <link href="assets/css/pace.min.css" rel="stylesheet"/>
  <script src="assets/js/pace.min.js"></script>
  <!--favicon-->
 <link rel="icon" href="assets/images/Design_sem_nome-removebg-preview.png" type="image/x-icon">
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

  <!-- Editor ao vivo -->
  <style>
    .live-editor-container {
      display: flex;
      flex-direction: column;
      gap: 20px;
      padding: 20px 0;
      font-family: sans-serif;
    }
    .editor-row {
      display: flex;
      gap: 20px;
    }
    .live-editor-container textarea::selection {
  background-color: #3399ff;
  color: #fff;
}
.live-editor-container textarea::-moz-selection {
  background-color: #3399ff;
  color: #fff;
}
.live-editor-container textarea:focus {
  outline: none;
  border: 2px solid #3399ff;
  box-shadow: 0 0 0 .2rem rgba(51,153,255,.25);
}
    .live-editor-col {
      flex: 1;
    }
    .live-editor-container textarea {
      width: 100%;
      height: 400px;
      font-family: monospace;
      font-size: 14px;
      padding: 10px;
      resize: vertical;
    }
    .live-editor-container iframe {
      width: 100%;
      height: 400px;
      border: 1px solid #ccc;
    }
    .notes-panel {
      width: 100%;
      min-height: 200px;
      padding: 10px;
      font-family: monospace;
      font-size: 14px;
      margin-top: 20px;
      background: #fff;
      color: #333;
      border: 1px solid #ccc;
    }
  </style>
</head>

<body class="bg-theme bg-theme1">

  <!-- start loader -->
  <div id="pageloader-overlay" class="visible incoming">
    <div class="loader-wrapper-outer"><div class="loader-wrapper-inner"><div class="loader"></div></div></div>
  </div>
  <!-- end loader -->

  <!-- Start wrapper-->
  <div id="wrapper">
 
  <!--Start sidebar-wrapper-->
   <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">

    
  <div class="brand-logo">
    <a href="index.php">
      <img src="assets/images/Design_sem_nome-removebg-preview.png" class="logo-icon" alt="logo icon" style="width: 100px; height: auto;">
      <h5 class="logo-text">Studio Codar</h5>
    </a>
  </div>

  <?php include '../logar/sidebar.php'; ?>

</div>
   

   </div>
    <!--End sidebar-wrapper-->

 

    <div class="clearfix"></div>

    <div class="content-wrapper">
      <div class="container-fluid">

        <!-- Live HTML/CSS/JS Editor -->
        <div class="live-editor-container">
          <div class="editor-row">
            <div class="live-editor-col">
              <h2>Digite o código HTML abaixo:</h2>
              <textarea id="editor"><h1>Olá, mundo!</h1>
<p>Este é um editor HTML ao vivo.</p>
<style>
  body { background-color: #ffffff; color: #333; }
</style>
<script>
  console.log('Rodando JS...');
</script>
              </textarea>
            </div>
            <div class="live-editor-col">
              <h2>Resultado:</h2>
              <iframe id="preview"></iframe>
            </div>
          </div>
          <div class="live-editor-col">
            <h2>Anotações:</h2>
            <textarea id="notes" class="notes-panel" placeholder="Digite suas anotações aqui..."></textarea>
          </div>
        </div>
        <script>
          const editor = document.getElementById('editor');
          const preview = document.getElementById('preview');
          function updatePreview() {
            preview.srcdoc = editor.value;
          }
          editor.addEventListener('input', updatePreview);
          updatePreview();
        </script>
        <!-- End Live Editor -->

      </div><!-- End container-fluid-->
    </div><!-- End content-wrapper-->

    <!--Start Back To Top Button-->
    <a href="javascript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i></a>
    <!--End Back To Top Button-->

    <!--Start footer-->
    <footer class="footer">
      <div class="container">
        <div class="text-center">
          Copyright © 2025 Studio Codar
        </div>
      </div>
    </footer>
    <!--End footer-->

  </div><!-- End wrapper-->

  <!-- Bootstrap core JavaScript-->
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/popper.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <!-- simplebar js -->
  <script src="assets/plugins/simplebar/js/simplebar.js"></script>
  <!-- sidebar-menu js -->
  <script src="assets/js/sidebar-menu.js"></script>
  <!-- Custom scripts -->
  <script src="assets/js/app-script.js"></script>
  <script>
    const notes = document.getElementById('notes');
const notesKey = 'studioCodarNotes';

// Carrega a anotação salva ao abrir a página
window.addEventListener('load', () => {
  const savedNotes = localStorage.getItem(notesKey);
  if (savedNotes) {
    notes.value = savedNotes;
  }
});

// Salva a anotação toda vez que o usuário digitar
notes.addEventListener('input', () => {
  localStorage.setItem(notesKey, notes.value);
});
  </script>

</body>
</html>
