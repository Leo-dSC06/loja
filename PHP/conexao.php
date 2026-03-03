<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lojinha";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Definir charset para UTF-8 (importante para acentos)
$conn->set_charset("utf8mb4");
?>