<?php
session_start();
session_unset();
session_destroy();

// Redireciona para o login dentro da pasta logar
header("Location: /studiocodar/logar/login.php");
exit();
