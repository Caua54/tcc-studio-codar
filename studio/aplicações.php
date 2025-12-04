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
 
  <h1>Lista Completa de Linguagens de Programação e Seus Principais Usos</h1>

  <p>As linguagens de programação são ferramentas essenciais no desenvolvimento de software, permitindo que profissionais construam desde sistemas e sites até aplicativos complexos. Elas podem ser classificadas de acordo com seus paradigmas, áreas de aplicação e setores nos quais são mais utilizadas. Neste artigo, você encontrará uma lista organizada das linguagens mais relevantes da atualidade e suas principais aplicações.</p>

  <h2>Classificação das Linguagens de Programação</h2>

  <h3>1. Por Paradigma</h3>

  <h4>Linguagens Procedurais</h4>
  <p>Esse estilo de programação executa instruções em sequência lógica. C é amplamente usada em sistemas embarcados e desenvolvimento de sistemas operacionais. Pascal é comum no ensino da programação estruturada, enquanto BASIC é reconhecida por sua simplicidade, ideal para iniciantes.</p>
  <ul>
    <li><strong>C</strong> – Sistemas embarcados, sistemas operacionais</li>
    <li><strong>Pascal</strong> – Ensino de programação, desenvolvimento estruturado</li>
    <li><strong>BASIC</strong> – Introdução à programação</li>
  </ul>

  <h4>Linguagens Orientadas a Objetos</h4>
  <p>Na programação orientada a objetos (POO), os dados e comportamentos são organizados em objetos. Java é muito usada em sistemas corporativos e no desenvolvimento Android. C++ é preferida em jogos e aplicações de alto desempenho. Já Python é bastante versátil, sendo aplicada em web, automação e ciência de dados.</p>
  <ul>
    <li><strong>Java</strong> – Sistemas empresariais, Android</li>
    <li><strong>C++</strong> – Jogos, softwares de alto desempenho</li>
    <li><strong>Python</strong> – Web, análise de dados, automação</li>
  </ul>

  <h4>Linguagens Funcionais</h4>
  <p>Paradigmas funcionais focam em funções puras e dados imutáveis. Haskell é muito usada no meio acadêmico, Lisp é conhecida por sua aplicação em IA e computação simbólica, e F# se destaca em soluções financeiras e científicas.</p>
  <ul>
    <li><strong>Haskell</strong> – Pesquisa, ensino</li>
    <li><strong>Lisp</strong> – Inteligência artificial, computação simbólica</li>
    <li><strong>F#</strong> – Finanças, ciência computacional</li>
  </ul>

  <h4>Linguagens de Script</h4>
  <p>Geralmente utilizadas para automação ou scripts rápidos, essas linguagens são populares por sua leveza. JavaScript domina o desenvolvimento web. Python também aparece nesse campo, além de ser forte em dados. Ruby se destaca em aplicações web e automação com foco em DevOps.</p>
  <ul>
    <li><strong>JavaScript</strong> – Web (front-end e back-end)</li>
    <li><strong>Python</strong> – Scripting, automação, dados</li>
    <li><strong>Ruby</strong> – Web, automação (DevOps)</li>
  </ul>

  <h3>2. Por Aplicação</h3>

  <h4>Desenvolvimento Web</h4>
  <p>JavaScript é a base do desenvolvimento front-end e pode ser usado no back-end com Node.js. PHP ainda é bastante utilizado no servidor. Ruby tem grande força com o framework Ruby on Rails. TypeScript, por sua vez, é um JavaScript com tipagem forte, oferecendo mais segurança ao código.</p>
  <ul>
    <li><strong>JavaScript</strong> – Full stack (front e back-end)</li>
    <li><strong>PHP</strong> – Servidor (back-end)</li>
    <li><strong>Ruby</strong> – Web com Ruby on Rails</li>
    <li><strong>TypeScript</strong> – JavaScript tipado</li>
  </ul>

  <h4>Desenvolvimento Mobile</h4>
  <ul>
    <li><strong>Swift</strong> – Aplicações para iOS</li>
    <li><strong>Kotlin</strong> – Aplicações Android</li>
    <li><strong>Dart</strong> – Mobile multiplataforma (Flutter)</li>
  </ul>

  <h4>Desenvolvimento de Jogos</h4>
  <ul>
    <li><strong>C++</strong> – Unreal Engine, jogos de alta performance</li>
    <li><strong>C#</strong> – Unity, jogos multiplataforma</li>
    <li><strong>Lua</strong> – Scripts para lógica de jogos</li>
  </ul>

  <h4>Ciência de Dados e Inteligência Artificial</h4>
  <ul>
    <li><strong>Python</strong> – IA, machine learning, análise de dados</li>
    <li><strong>R</strong> – Estatística, gráficos e visualizações</li>
    <li><strong>Julia</strong> – Computação científica de alta performance</li>
  </ul>

  <h4>Programação de Sistemas</h4>
  <ul>
    <li><strong>C</strong> – Sistemas operacionais, dispositivos embarcados</li>
    <li><strong>Rust</strong> – Segurança de memória, sistemas confiáveis</li>
    <li><strong>Go</strong> – Aplicações cloud, serviços concorrentes</li>
  </ul>

  <h3>Tabela Resumo – Linguagens e Suas Utilidades</h3>

  <table>
    <caption>ㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤㅤ</caption>
    <thead>
      <tr>
        <th>Linguagem</th>
        <th>Categoria</th>
        <th>Aplicação Principal</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>Assembly</td><td>Baixo Nível</td><td>Hardware, sistemas embarcados</td></tr>
      <tr><td>C</td><td>Baixo Nível</td><td>Sistemas, embarcados</td></tr>
      <tr><td>C++</td><td>Alto Nível</td><td>Jogos, performance</td></tr>
      <tr><td>Java</td><td>Alto Nível</td><td>Corporativo, Android</td></tr>
      <tr><td>Python</td><td>Alto Nível</td><td>Web, dados, IA</td></tr>
      <tr><td>JavaScript</td><td>Alto Nível</td><td>Web, scripts</td></tr>
      <tr><td>TypeScript</td><td>Alto Nível</td><td>Web tipada</td></tr>
      <tr><td>C#</td><td>Alto Nível</td><td>Unity, apps Windows</td></tr>
      <tr><td>Swift</td><td>Alto Nível</td><td>iOS, macOS</td></tr>
      <tr><td>Kotlin</td><td>Alto Nível</td><td>Android</td></tr>
      <tr><td>PHP</td><td>Alto Nível</td><td>Web (servidor)</td></tr>
      <tr><td>Ruby</td><td>Alto Nível</td><td>Web, DevOps</td></tr>
      <tr><td>Go</td><td>Alto Nível</td><td>Nuvem, apps escaláveis</td></tr>
      <tr><td>Rust</td><td>Baixo Nível</td><td>Segurança em sistemas</td></tr>
      <tr><td>R</td><td>Alto Nível</td><td>Estatísticas, ciência de dados</td></tr>
      <tr><td>Julia</td><td>Alto Nível</td><td>Computação científica</td></tr>
      <tr><td>Perl</td><td>Alto Nível</td><td>Texto, automação</td></tr>
      <tr><td>Haskell</td><td>Alto Nível</td><td>Pesquisa, funcional</td></tr>
      <tr><td>Lisp</td><td>Alto Nível</td><td>IA, lógica simbólica</td></tr>
      <tr><td>F#</td><td>Alto Nível</td><td>Computação financeira</td></tr>
      <tr><td>Lua</td><td>Alto Nível</td><td>Scripts em jogos, embarcados</td></tr>
      <tr><td>Dart</td><td>Alto Nível</td><td>Web & Mobile (Flutter)</td></tr>
      <tr><td>Scala</td><td>Alto Nível</td><td>Big Data, aplicações web</td></tr>
      <tr><td>Shell (Bash)</td><td>Alto Nível</td><td>Administração de sistemas, automação</td></tr>
      <tr><td>MATLAB</td><td>Alto Nível</td><td>Engenharia, cálculos matemáticos</td></tr>
      <tr><td>Prolog</td><td>Alto Nível</td><td>Programação lógica, IA</td></tr>
      <tr><td>COBOL</td><td>Baixo Nível</td><td>Finanças, sistemas legados</td></tr>
      <tr><td>Fortran</td><td>Baixo Nível</td><td>Engenharia, simulações</td></tr>
      <tr><td>Ada</td><td>Baixo Nível</td><td>Setor aeroespacial, sistemas críticos</td></tr>
      <tr><td>Delphi</td><td>Alto Nível</td><td>Aplicações nativas para Windows</td></tr>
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
