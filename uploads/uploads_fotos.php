<?php
session_start();

// inclui o config.php
include '../config.php';

// verifica sessão
if (!isset($_SESSION['id'])) {
    header("Location: ../logar/login.php");
    exit();
}

$id = $_SESSION['id'];

// verifica se arquivo foi enviado
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {

    // pasta onde as fotos vão ficar
    $pasta = __DIR__ . "/../studio/user_fotos/"; // caminho real no servidor

    // cria a pasta se não existir
    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    // nome único do arquivo
    $nomeArquivo = time() . "-" . basename($_FILES['foto']['name']);
    $caminhoFinal = "user_fotos/" . $nomeArquivo; // caminho relativo para usar no <img>
    $caminhoTemp = $pasta . $nomeArquivo; // caminho completo no servidor

    // move o arquivo
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminhoTemp)) {

        // atualiza no banco
        $sql = "UPDATE register SET foto = '$caminhoFinal' WHERE id = $id";
        mysqli_query($conn, $sql);

        // atualiza a sessão
        $_SESSION['foto'] = $caminhoFinal;

        header("Location: ../studio/perfil.php");
        exit();
    }
}

// se der erro
header("Location: ../studio/perfil.php?erro=1");
exit();
?>
