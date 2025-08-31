<?php
include("conexao.php"); // importa a conexão com o banco

// Recebe os dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

// (opcional) Criptografa a senha
$senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

// Insere os dados no banco
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senhaCriptografada')";

if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href='login.html';</script>";
} else {
    echo "Erro ao cadastrar: " . mysqli_error($conexao);
}
?>