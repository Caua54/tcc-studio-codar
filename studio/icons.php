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
  <title>Studio Codar</title>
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
  
  <style>
    .code-example {
      background-color: #2d3748;
      border-radius: 8px;
      padding: 15px;
      margin: 10px 0;
      font-family: 'Courier New', monospace;
      color: #e2e8f0;
      border-left: 4px solid #4299e1;
    }
    
    .test-section {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      padding: 20px;
      margin: 20px 0;
      backdrop-filter: blur(10px);
    }
    
    .run-btn {
      background: linear-gradient(45deg, #4299e1, #3182ce);
      border: none;
      color: white;
      padding: 8px 16px;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 10px;
    }
    
    .run-btn:hover {
      background: linear-gradient(45deg, #3182ce, #2c5282);
    }
    
    .output {
      background-color: #1a202c;
      border-radius: 5px;
      padding: 10px;
      margin-top: 10px;
      color: #68d391;
      font-family: monospace;
      min-height: 40px;
      border: 1px solid #4a5568;
    }
    
    .lang-card {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      padding: 20px;
      margin: 15px 0;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: transform 0.3s ease;
    }
    
    .lang-card:hover {
      transform: translateY(-5px);
    }

/* Toast genérico */
.copy-toast {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: rgba(72, 187, 120, 0.9);
  color: #fff;
  padding: 10px 20px;
  border-radius: 5px;
  font-size: 0.9rem;
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.3s ease, transform 0.3s ease;
  z-index: 9999;
  pointer-events: none;
}
.copy-toast.show {
  opacity: 1;
  transform: translateY(0);
}


  </style>
</head>

<body class="bg-theme bg-theme1">

<!-- start loader -->
   <div id="pageloader-overlay" class="visible incoming"><div class="loader-wrapper-outer"><div class="loader-wrapper-inner" ><div class="loader"></div></div></div></div>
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

<!--Start topbar header-->

<!--End topbar header-->

<div class="clearfix"></div>
	
  <div class="content-wrapper">
    <div class="container-fluid">

   <div class="row mt-3">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Linguagens de Programação</h4>
          <p class="card-text">Escolha sua linguagem favorita e teste os exemplos Hello World</p>
              <!-- HTML -->
          <div class="lang-card">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <i class="zmdi zmdi-globe" style="font-size: 48px; color: #e34f26;"></i>
                <h5 style="color: #e34f26;">HTML</h5>
              </div>
              <div class="col-md-10">
                <p style="color: #ffffff;">Linguagem de marcação para estruturar páginas web</p>
                <div class="code-example"id="1">

&lt;!DOCTYPE html&gt;
&lt;html lang="pt-br"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;title&gt;Hello World&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;h1&gt;Hello, World!&lt;/h1&gt;
    &lt;p&gt;Bem-vindo ao Studio Codar!&lt;/p&gt;
    &lt;button onclick="alert('Olá!')"&gt;Clique aqui&lt;/button&gt;
&lt;/body&gt;
&lt;/html&gt;
                </div>
                <pre id="html-code" class=""></pre>
<button class="run-btn" onclick="CopyTexto('1')">▶ Copiar</button>
                <div id="html-output" class="output" style="display: none;"></div>
              </div>
            </div>
          </div>
  <!-- CSS -->
          <div class="lang-card">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <i class="zmdi zmdi-palette" style="font-size: 48px; color: #1572b6;"></i>
                <h5 style="color: #1572b6;">CSS</h5>
              </div>
              <div class="col-md-10">
                <p style="color: #ffffff;">Linguagem de estilização para design de páginas web</p>
                <div class="code-example"id="2">

/* Estilo básico */
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(45deg, #667eea, #764ba2);
    margin: 0;
    padding: 20px;
}

.hello-world {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    text-align: center;
    animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
                </div>
              <pre id="html-code" class=""></pre>
<button class="run-btn" onclick="CopyTexto('2')">▶ Copiar</button>
                <div id="css-output" class="output" style="display: none;"></div>
              </div>
            </div>
          </div>

          <!-- JavaScript -->
          <div class="lang-card">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <i class="zmdi zmdi-code-setting" style="font-size: 48px; color: #f7df1e;"></i>
                <h5 style="color: #f7df1e;">JavaScript</h5>
              </div>
              <div class="col-md-10">
                <p style="color: #ffffff;">Linguagem web dinâmica para desenvolvimento front-end e back-end</p>
                  <div class="code-example"id="3">

console.log("Hello, World!");

// Função simples
function saudacao(nome) {
    return `Olá, ${nome}!`;
}

console.log(saudacao("Studio Codar"));
                </div>
              <pre id="html-code" class=""></pre>
<button class="run-btn" onclick="CopyTexto('3')">▶ Copiar</button>
                <div id="js-output" class="output" style="display: none;"></div>
              </div>
            </div>
          </div>
        
            <!-- React -->
          <div class="lang-card">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <i class="zmdi zmdi-refresh" style="font-size: 48px; color: #61dafb;"></i>
                <h5 style="color: #61dafb;">React</h5>
              </div>
              <div class="col-md-10">
                <p style="color: #ffffff;">Biblioteca JavaScript para construção de interfaces de usuário</p>
                  <div class="code-example"id="4">
import React, { useState } from 'react';

function HelloWorld() {
    const [nome, setNome] = useState('World');
    
    return (
        &lt;div className="hello-container"&gt;
            &lt;h1&gt;Hello, {nome}!&lt;/h1&gt;
            &lt;input 
                type="text" 
                value={nome}
                onChange={(e) =&gt; setNome(e.target.value)}
                placeholder="Digite seu nome"
            /&gt;
            &lt;p&gt;Bem-vindo ao Studio Codar!&lt;/p&gt;
        &lt;/div&gt;
    );
}

export default HelloWorld;
                </div>
                <pre id="html-code" class=""></pre>
<button class="run-btn" onclick="CopyTexto('4')">▶ Copiar</button>
                <div id="react-output" class="output" style="display: none;"></div>
              </div>
            </div>
          </div>

          <!-- Python -->
          <div class="lang-card">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <i class="zmdi zmdi-code" style="font-size: 48px; color: #3776ab;"></i>
                <h5 style="color: #3776ab;">Python</h5>
              </div>
              <div class="col-md-10">
                <p style="color: #ffffff;">Linguagem simples e poderosa para ciência de dados e desenvolvimento web</p>
                  <div class="code-example"id="5">
print("Hello, World!")

# Função simples
def saudacao(nome):
    return f"Olá, {nome}!"

print(saudacao("Studio Codar"))

# Lista e loop
linguagens = ["Python", "JavaScript", "Java"]
for lang in linguagens:
    print(f"Eu amo {lang}!")
                </div>
                <pre id="html-code" class=""></pre>
<button class="run-btn" onclick="CopyTexto('5')">▶ Copiar</button>
                <div id="python-output" class="output" style="display: none;"></div>
              </div>
            </div>
          </div>

          <!-- Java -->
          <div class="lang-card">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <i class="zmdi zmdi-coffee" style="font-size: 48px; color: #ed8b00;"></i>
                <h5 style="color: #ed8b00;">Java</h5>
              </div>
              <div class="col-md-10">
                <p style="color: #ffffff;">Linguagem orientada a objetos robusta para aplicações empresariais</p>
                <div class="code-example"id="6">
public class HelloWorld {
    public static void main(String[] args) {
        System.out.println("Hello, World!");
        
        // Método simples
        saudacao("Studio Codar");
    }
    
    public static void saudacao(String nome) {
        System.out.println("Olá, " + nome + "!");
    }
}
                </div>
               <pre id="html-code" class=""></pre>
<button class="run-btn" onclick="CopyTexto('6')">▶ Copiar</button>
                <div id="java-output" class="output" style="display: none;"></div>
              </div>
            </div>
          </div>

          <!-- C++ -->
          <div class="lang-card">
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <i class="zmdi zmdi-settings" style="font-size: 48px; color: #00599c;"></i>
                <h5 style="color: #00599c;">C++</h5>
              </div>
              <div class="col-md-10">
                <p style="color: #ffffff;">Linguagem de alto desempenho para sistemas e jogos</p>
                 <div class="code-example"id="7">
#include &lt;iostream&gt;
#include &lt;string&gt;

using namespace std;

void saudacao(string nome) {
    cout &lt;&lt; "Olá, " &lt;&lt; nome &lt;&lt; "!" &lt;&lt; endl;
}

int main() {
    cout &lt;&lt; "Hello, World!" &lt;&lt; endl;
    saudacao("Studio Codar");
    return 0;
}
                </div>
               <pre id="html-code" class=""></pre>
<button class="run-btn" onclick="CopyTexto('7')">▶ Copiar</button>
                <div id="cpp-output" class="output" style="display: none;"></div>
              </div>
            </div>
          </div>

          <!-- HTML -->
          <div class></div>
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
  
  <!-- Custom scripts -->
  <script src="assets/js/app-script.js"></script>
  
<script>
function CopyTexto(id){
  const elemento = document.getElementById(id);
  const range = document.createRange();
  range.selectNodeContents(elemento);
  const sel = window.getSelection();
  sel.removeAllRanges();
  sel.addRange(range);

  let ok = false;
  try {
    ok = document.execCommand('copy');
  } catch {
    ok = false;
  }
  sel.removeAllRanges();

  if (ok) {
    showCopyToast('Copiado!');
  } else {
    showCopyToast('Falha ao copiar');
  }
}

function showCopyToast(msg) {
  const toast = document.getElementById('copy-toast');
  toast.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => {
    toast.classList.remove('show');
  }, 2000);
}
</script>

<!-- ... todo o conteúdo da página ... -->

<!-- Toast de cópia -->
<div id="copy-toast" class="copy-toast">Copiado!</div>

</body>
</html>
