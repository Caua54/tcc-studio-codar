<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechBot Assist</title>
    
    <!-- Dashboard CSS -->
     
    <link href="https://cdn.jsdelivr.net/npm/pace-js@latest/themes/black/pace-theme-flash.css" rel="stylesheet" />
    <link href="assets/css/pace.min.css" rel="stylesheet"/>
    <link href="assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet"/>
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet"/>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="assets/css/animate.css" rel="stylesheet"/>
    <link href="assets/css/icons.css" rel="stylesheet"/>
    <link href="assets/css/sidebar-menu.css" rel="stylesheet"/>
    <link href="assets/css/app-style.css" rel="stylesheet"/>
    
    <!-- Custom Chat Styles -->
    <style>
        /* ...existing code... */

        /* histórico: rolagem para baixo e layout vertical */
        #history-list {
            max-height: calc(100vh - 220px); /* ajuste se tiver header maior/menor */
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        #history-list li {
            border: 1px solid rgba(255,255,255,0.12);
            padding: 10px;
            margin: 0 0 10px 0;
            border-radius: 5px;
            background: rgba(0,0,0,0.06);
            word-break: break-word;
        }

        #history-list li:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .chat-layout {
            display: flex;
            height: calc(100vh - 60px);
        }
        
        .chat-container {
            flex: 1;
            max-width: 800px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 20px;
        }
        
        .chat-box {
            height: calc(100% - 60px);
            overflow-y: auto;
            margin-bottom: 20px;
        }
        
        .chat-input {
            display: flex;
            gap: 10px;
        }
        
        .chat-input input {
            flex: 1;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .chat-input button {
            padding: 10px 20px;
            border-radius: 5px;
            background: #0d6efd;
            color: white;
            border: none;
            cursor: pointer;
        }
        
        .history-sidebar {
            width: 250px;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            color: white;
        }
    </style>
</head>

<body class="bg-theme bg-theme1">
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
        <!-- Main Content -->
        <div class="content-wrapper">
            <div class="chat-layout">
                <!-- Center Chat -->
                <div class="chat-container">
                    <div class="chat-box" id="historic"></div>
                    <div class="chat-input">
                        <input type="text" id="message-input" placeholder="Digite sua mensagem...">
                        <button id="btn-submit" onclick="sendMessage()">Enviar</button>
                    </div>
                </div>
                
                <!-- Right History Sidebar -->
                <div class="history-sidebar">
                    <h3>Histórico</h3>
                    <ul id="history-list"></ul>
                </div> 
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.js"></script>
    <script src="assets/js/sidebar-menu.js"></script>
    <script src="assets/js/app-script.js"></script>
    <script src="main.js"></script>
    <script>
      // auto-scroll para baixo ao carregar e quando novos itens são adicionados
      (function(){
        const list = document.getElementById('history-list');
        if(!list) return;
        // rolar ao carregar a página
        window.addEventListener('load', () => {
          list.scrollTop = list.scrollHeight;
        });
        // observar adição de items e rolar para o fim
        const obs = new MutationObserver(() => {
          list.scrollTop = list.scrollHeight;
        });
        obs.observe(list, { childList: true });
      })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
</body>
</html>
