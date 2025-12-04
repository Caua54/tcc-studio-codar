<?php
session_start();

// define valores de teste
if (!isset($_SESSION['teste'])) {
    $_SESSION['teste'] = "sessao_ativa";
    echo "Sessão criada!";
} else {
    echo "Sessão já existe: " . $_SESSION['teste'];
}
?>
