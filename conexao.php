<?php 
$host = "localhost"; //máquina
$user = "root"; //admin
$pass = ""; //senha do MySQL
$db = "crud_usuario"; //tabela que ira puxar bd

$conn = mysqli_connect(hostname: $host, username: $user, password: $pass, database: $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error()); // die= interrompe o sistema
}
?>