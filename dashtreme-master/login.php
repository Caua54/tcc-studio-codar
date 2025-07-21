<?php
session_start();
include("conexao.php");

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

// Proteção básica contra SQL Injection (melhore com prepared statements se puder)
$usuario = $conexao->real_escape_string($usuario);
$senha = $conexao->real_escape_string($senha);

// Exemplo de login simples sem criptografia
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND senha = '$senha'";
$resultado = $conexao->query($sql);

if ($resultado->num_rows > 0) {
    $_SESSION['usuario'] = $usuario;
    header("Location: painel.php"); // redireciona após login
    exit();
} else {
    echo "<script>alert('Usuário ou senha inválidos');window.location.href='login.html';</script>";
}
?>
