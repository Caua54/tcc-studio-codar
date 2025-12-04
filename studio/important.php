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
  <link href="assets/css/custom-style.css" rel="stylesheet"/>
  
</head>

<body class="bg-theme bg-theme1">
 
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
  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      max-width: 900px;
      margin: 20px auto;
      padding: 0 20px;
      background: #f9f9f9;
      color: #333;
    }
    h1, h2, h3 {
      color: #ffffff;
    }
    h1 {
      text-align: center;
      margin-bottom: 10px;
        color: #ffffff;
    }
    p {
      margin-bottom: 1em;
        color: #ffffff;
    }
    ul, ol {
      margin-left: 20px;
      margin-bottom: 1em;
        color: #ffffff;
      
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      margin-bottom: 40px;
      
    }
    table, th, td {
      border: 1px solid #ccc;

    }
    th, td {
      padding: 8px 12px;
      text-align: left;
        color: #ffffff;
    }
    th {
      background-color: #000000;
      color: white;
    }
    caption {
      font-weight: bold;
      margin-bottom: 10px;
      font-size: 1.1em;
    }
    footer {
      text-align: center;
      font-size: 0.9em;
      color: #ffffff;
      margin-top: 50px;
      border-top: 1px solid #ddd;
      padding-top: 15px;
    }
  </style>
</head>
<body>

  <h1>O que é Programação?</h1>

  <p>A programação é o processo de escrever, testar e manter códigos que dizem ao computador o que fazer. Com ela, podemos criar sites, aplicativos, jogos, automações e muito mais. A programação está por trás de quase toda tecnologia que usamos no nosso dia a dia.</p>

  <h2>Principais Ferramentas e Programas de Programação</h2>

  <table>
    <thead>
      <tr>
        <th>Ferramenta</th>
        <th>Categoria</th>
        <th>Descrição</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Visual Studio Code</td>
        <td>Editor de Código</td>
        <td>Editor leve, gratuito e com milhares de extensões. Suporta diversas linguagens e possui terminal integrado.</td>
      </tr>
      <tr>
        <td>Sublime Text</td>
        <td>Editor de Código</td>
        <td>Editor rápido e personalizável. Possui recursos avançados como múltiplas seleções e minimapa.</td>
      </tr>
      <tr>
        <td>IntelliJ IDEA</td>
        <td>IDE</td>
        <td>Ambiente completo de desenvolvimento, ideal para Java e outras linguagens. Oferece refatoração inteligente e testes.</td>
      </tr>
      <tr>
        <td>PyCharm</td>
        <td>IDE</td>
        <td>Especializado em Python, com suporte a Django, testes, debug e auto complete inteligente.</td>
      </tr>
      <tr>
        <td>GCC</td>
        <td>Compilador</td>
        <td>Compilador usado para linguagens como C e C++. Muito usado em sistemas Linux.</td>
      </tr>
      <tr>
        <td>Git e GitHub</td>
        <td>Controle de Versão</td>
        <td>Ferramentas essenciais para versionar projetos, colaborar em equipe e publicar código online.</td>
      </tr>
      <tr>
        <td>Docker</td>
        <td>Containerização</td>
        <td>Permite criar ambientes isolados para rodar aplicações, facilitando testes e deploy.</td>
      </tr>
      <tr>
        <td>Postman</td>
        <td>Testes de API</td>
        <td>Utilizado para testar, documentar e automatizar chamadas de APIs REST.</td>
      </tr>
    </tbody>
  </table>
   

	<footer class="footer">
      <div class="container">
        <div class="text-center">
          Copyright © 2025 Studio Codar
        </div>
      </div>
    </footer>
</body>

  <!-- Bootstrap core JavaScript-->
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/popper.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
	
 <!-- simplebar js -->
  <script src="assets/plugins/simplebar/js/simplebar.js"></script>
  <!-- sidebar-menu js -->
  <script src="assets/js/sidebar-menu.js"></script>
  <!-- loader scripts -->
  <script src="assets/js/jquery.loading-indicator.js"></script>
  <!-- Custom scripts -->
  <script src="assets/js/app-script.js"></script>
  <!-- Chart js -->
  
  <script src="assets/plugins/Chart.js/Chart.min.js"></script>
 
  <!-- Index js -->
  <script src="assets/js/index.js"></script>

</html>
