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
   <!--End sidebar-wrapper-->

<!--Start topbar header-->

<!--End topbar header-->

<div class="clearfix"></div>
	
  <div class="content-wrapper">
    <div class="container-fluid">

  <!--Start Dashboard Content-->
 <div class="card mt-3">
  <div class="card-content">
    <div class="row row-group m-0">
      <div class="col-12 col-lg-12 border-light">
        <div class="card-body">
          <h5 class="text-white mb-0">Bem-vindo ao Painel de Programas <span class="float-right"><i class="fa fa-code"></i></span></h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:100%"></div>
          </div>
          <p class="mb-0 text-white small-font">
            Aqui você encontra os <strong>programas oficiais</strong> disponíveis no sistema. Gerencie, visualize e acompanhe o desempenho de cada item abaixo. Clique nas opções para mais ações.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
	<div class="card mt-3">
    <div class="card-content">
        <div class="row row-group m-0">
            <div class="col-12 col-lg-6 col-xl-3 border-light">
                <div class="card-body">
                  <h5 class="text-white mb-0">Execuções rapidas<span class="float-right"><i class="fa fa-microchip"></i></span></h5>
                    <div class="progress my-3" style="height:3px;">
                       <div class="progress-bar" style="width:55%"></div>
                    </div>
                  <p class="mb-0 text-white small-font"> <a href="programar.php" class="text-white">Executar</a> > <span class="float-right"> <i class="zmdi zmdi-long-arrow-up"></i></span></p>
                </div>
            </div>
            <div class="col-12 col-lg-6 col-xl-3 border-light">
                <div class="card-body">
                  <h5 class="text-white mb-0">Aprender a programar <span class="float-right"><i class="fa fa-laptop"></i></span></h5>
                    <div class="progress my-3" style="height:3px;">
                       <div class="progress-bar" style="width:55%"></div>
                    </div>
                  <p class="mb-0 text-white small-font"> <a href="icons.php" class="text-white">Ver e aprender</a> ><span class="float-right"><i class="zmdi zmdi-long-arrow-up"></i></span></p>
                </div>
            </div>
            
        </div>
    </div>
 </div>  

	<!--End Row-->
	
	<div class="row">
	 <div class="col-12 col-lg-12">
	   <div class="card">
	     <div class="card-header">Programas Oficiais
		  <div class="card-action">
             <div class="dropdown">
             <a href="javascript:void();" class="dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown">
             </a>
              <div class="dropdown-menu dropdown-menu-right">
              <a class="dropdown-item" href="javascript:void();">adicionar</a>
              <a class="dropdown-item" href="javascript:void();"></a>
              <a class="dropdown-item" href="javascript:void();">Something else here</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="javascript:void();">Separated link</a>
               </div>
              </div>
             </div> 
		 </div>
	       <div class="table-responsive">
                 <table class="table align-items-center table-flush table-borderless">
                  <thead>
                   
                   </thead>
                   <tbody><style>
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

</style>

<table>
 <tr>
  <td><a href="https://code.visualstudio.com/" target="_blank" class="btn btn-purple">VS Code</a></td>
  <td><a href="https://www.sublimetext.com/" target="_blank" class="btn btn-purple">Sublime Text</a></td>
  <td><a href="https://atom.io/" target="_blank" class="btn btn-purple">Atom</a></td>
</tr>
<tr>
  <td><a href="https://nodejs.org/" target="_blank" class="btn btn-purple">Node.js</a></td>
  <td><a href="https://git-scm.com/" target="_blank" class="btn btn-purple">Git</a></td>
  <td><a href="https://desktop.github.com/" target="_blank" class="btn btn-purple">GitHub Desktop</a></td>
</tr>
<tr>
  <td><a href="https://www.postman.com/" target="_blank" class="btn btn-purple">Postman</a></td>
  <td><a href="https://www.docker.com/" target="_blank" class="btn btn-purple">Docker</a></td>
  <td><a href="https://www.mongodb.com/try/download/community" target="_blank" class="btn btn-purple">MongoDB</a></td>
</tr>
<tr>
  <td><a href="https://www.python.org/downloads/" target="_blank" class="btn btn-purple">Python</a></td>
  <td><a href="https://www.jetbrains.com/webstorm/" target="_blank" class="btn btn-purple">WebStorm</a></td>
  <td><a href="https://www.mysql.com/downloads/" target="_blank" class="btn btn-purple">MySQL</a></td>
</tr>
</table><!--End Row-->

      <!--End Dashboard Content-->
	  
	<!--start overlay-->
		  <div class="overlay toggle-menu"></div>
		<!--end overlay-->
		
    </div>
    <!-- End container-fluid-->
    
    </div><!--End content-wrapper-->
   <!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->
	 <title>Download de Templates</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f2f2f2; margin:0; padding:20px; }
    h1 { text-align: center; color: #333; }
    .lista { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .item { background:#fff; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); padding:15px; text-align:center; }
    .item img { width:100%; border-radius:5px; }
    .item h3 { margin:10px 0 5px; color:#222; }
    .item p { color:#555; font-size:0.9em; }
    .item button { margin-top:10px; padding:10px 20px; background:#007BFF; color:#fff; border:none; border-radius:5px; cursor:pointer; }
    .item button:hover { background:#0056b3; }
  </style>
  <style>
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
<body>
  <div class="container">
    <h1 class="text-white mt-4 mb-4">Templates</h1>
  <footer style="text-align:center; margin-top:40px; font-size:14px; color:#ffffff;">
  Templates fornecidos por
  <a href="https://bootstrapmade.com/" target="_blank" rel="noopener noreferrer" style="color:#003cff; text-decoration:none;">
    BootstrapMade
  </a>
   clique para mais 
</footer>
  </div>
  <div class="lista">
    <!-- 1 Massively -->
   <div class="item">
  <img src="https://html5up.net/uploads/images/massively.jpg" alt="Telefásico">
  <a href="https://html5up.net/massively" target="_blank" class="btn-view">ver</a>
  <h3>Massively</h3>
  <p>Template responsivo com barras laterais dinâmicas.</p>
  <a href="templates/massively.zip" download>
    <button>Baixar</button>
  </a>
</div>
    <!-- 2 Phantom -->
    <div class="item">
    <img src="https://html5up.net/uploads/images/phantom.jpg" alt="Vinte">
    <a href="https://html5up.net/phantom" target="_blank" class="btn-view">ver</a>
    <h3>Phantom</h3>
    <p>Layout minimalista e elegante, perfeito para sites institucionais.</p>
    <a href="templates/phantom.zip" download><button>Baixar</button></a>
  </div>
    <!-- 3 Hyperspace -->
     <div class="item">
    <img src="https://html5up.net/uploads/images/hyperspace.jpg" alt="Dimensão">
    <a href="https://html5up.net/hyperspace" target="_blank" class="btn-view">ver</a>
    <h3>Hyperspace</h3>
    <p>Design moderno e responsivo para portfólios ou serviços.</p>
    <a href="templates/hyperspace.zip" download><button>Baixar</button></a>
  </div>
    <!-- 4 Forty -->
   <div class="item">
    <img src="https://html5up.net/uploads/images/forty.jpg" alt="SnapFolio">
    <a href="https://html5up.net/forty" target="_blank" class="btn-view">ver</a>
    <h3>Forty</h3>
    <p>Portfolio escuro e profissional, ideal para freelancers.</p>
    <a href="templates/forty.zip" download><button>Baixar</button></a>
  </div>
    <!-- 5 Ethereal -->
     <div class="item">
    <img src="https://html5up.net/uploads/images/ethereal.jpg" alt="Inventar">
    <a href="https://html5up.net/ethereal" target="_blank" class="btn-view">ver</a>
    <h3>Ethereal</h3>
    <p>Template empresarial versátil para startups e agências.</p>
    <a href="templates/ethereal.zip" download><button>Baixar</button></a>
  </div>
    <!-- 6 Editorial -->
 <div class="item">
    <img src="https://html5up.net/uploads/images/editorial.jpg" alt="EasyFolio">
    <a href="https://html5up.net/editorial" target="_blank" class="btn-view">ver</a>
    <h3>Editorial</h3>
    <p>Portfolio clean e responsivo para exibir trabalhos.</p>
    <a href="templates/editorial.zip" download><button>Baixar</button></a>
  </div>
</div>

	<!--Start footer-->
	<footer class="footer">
      <div class="container">
        <div class="text-center">
          Copyright © 2025 Studio Codar
        </div>
      </div>
    </footer>
	<!--End footer-->
	
   
  </div><!--End wrapper-->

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

  
</body>
</html>
