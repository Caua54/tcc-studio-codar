<?php
$host = "localhost";
$user = "root";
$pass = ""; // coloque sua senha do MySQL se houver
$dbname = "studio_codar"; // nome do banco de dados

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>