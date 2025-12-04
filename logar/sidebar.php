<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- sidebar.php -->
<div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
  <div class="brand-logo">
    <a href="index.php">
      <img src="assets/images/Design_sem_nome-removebg-preview.png" class="logo-icon" alt="logo icon" style="width: 100px; height: auto;">
      <h5 class="logo-text">Studio Codar</h5>
    </a>
  </div>

  <ul class="sidebar-menu do-nicescrol">
    <li class="sidebar-header">PROJETAR</li>
    <li>
      <a href="index.php">
        <i class="zmdi zmdi-view-dashboard"></i> <span>Menu</span>
      </a>
    </li>

    <li>
      <a href="icons.php">
        <i class="zmdi zmdi-invert-colors"></i> <span>Códigos</span>
      </a>
    </li>

    <li>
      <a href="programar.php">
        <i class="zmdi zmdi-format-list-bulleted"></i> <span>Programar</span>
      </a>
    </li>

    <li>
      <a href="aplicações.php">
        <i class="zmdi zmdi-apps"></i><span>Aplicações</span>
      </a>
    </li>

    <?php if (isset($_SESSION['nome'])): ?>
  <!-- Usuário logado: mostra 'Minha conta' e 'Sair' -->
  <li>
    <a href="perfil.php">
      <i class="zmdi zmdi-account-circle"></i>
      <span>Minha conta (<?= htmlspecialchars($_SESSION['nome']) ?>)</span>
    </a>
  </li>
  <li>
    <a href="/studiocodar/logar/logout.php">
      <i class="zmdi zmdi-power"></i> <span>Sair</span>
    </a>
  </li>
<?php else: ?>
  <!-- Não logado: mostra Registrar e Entrar -->
  <li>
    <a href="../logar/register.php">
      <i class="zmdi zmdi-account-add"></i><span>Registrar</span>
    </a>
  </li>

  <li>
    <a href="../logar/login.php">
      <i class="zmdi zmdi-account"></i> <span>Entrar</span>
    </a>
  </li>
<?php endif; ?>


    <li class="sidebar-header">ASSISTÊNCIA</li>
    <li><a href="important.php"><i class="zmdi zmdi-coffee text-danger"></i> <span>Importante</span></a></li>
    <li><a href="TechBot.php"><i class="zmdi zmdi-chart-donut text-success"></i> <span>TechBotIA 1.5</span></a></li>
  </ul>
</div>
