<?php
$servername = "localhost";
$username = "root";
$password = "";
$banco = "lojinha";

// Conexão SEM banco de dados
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("❌ Falha na conexão: " . $conn->connect_error);
}

echo "<h2>Criação do Banco de Dados</h2>";

// Criar banco de dados
$sql = "CREATE DATABASE IF NOT EXISTS $banco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Banco de dados '$banco' criado/verificado com sucesso<br>";
} else {
    die("❌ Erro ao criar banco: " . $conn->error);
}

// Selecionar o banco
$conn->select_db($banco);

// Criar tabela usuarios
$sql = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    endereco VARCHAR(150),
    endereco2 VARCHAR(150),
    cidade VARCHAR(100),
    estado VARCHAR(2),
    cep VARCHAR(20),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Tabela 'usuarios' criada/verificada com sucesso<br>";
} else {
    echo "❌ Erro ao criar tabela: " . $conn->error;
}

// Verificar se a tabela foi criada
$result = $conn->query("SHOW TABLES LIKE 'usuarios'");
if ($result->num_rows > 0) {
    echo "✅ Tabela 'usuarios' existe no banco<br>";
    
    // Mostrar estrutura da tabela
    $result = $conn->query("DESCRIBE usuarios");
    echo "<h3>Estrutura da tabela:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Chave</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tabela 'usuarios' NÃO foi encontrada!<br>";
}

$conn->close();

echo "<br><br>";
echo "🎯 <strong>Próximos passos:</strong><br>";
echo "1. Acesse o phpMyAdmin<br>";
echo "2. Verifique se o banco 'lojinha' foi criado<br>";
echo "3. Verifique se a tabela 'usuarios' existe<br>";
echo "4. <a href='../cadastro.html'>Fazer um cadastro de teste</a><br>";
?>