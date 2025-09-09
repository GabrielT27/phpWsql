<?php
include "conexao.php"; //tenta conexão

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $usuario = $_GET['usuario'];
    $senha = $_GET['senha'];
    $sql = "INSERT INTO usuarios(usuario, senha) VALUES ('$usuario', '$senha')";
    if (mysqli_query(mysql: $conn, query: $sql)) {
        header(header: "Location: cadastro.php");
    } 
    else {
        echo "Erro: " . mysqli_error(mysql: $conn);
    }
}
?>
