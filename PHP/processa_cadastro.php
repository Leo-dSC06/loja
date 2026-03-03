<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../cadastro.html");
    exit;
}

include "conexao.php";


// Verificar se todos os campos foram enviados
if (empty($_POST['nome']) || empty($_POST['email']) || empty($_POST['senha'])) {
    die("Erro: Dados obrigatórios não preenchidos!");
}


// Receber dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
$endereco = $_POST['endereco'] ?? '';
$endereco2 = $_POST['endereco2'] ?? '';
$cidade = $_POST['cidade'] ?? '';
$estado = $_POST['estado'] ?? '';
$cep = $_POST['cep'] ?? '';

// Preparar SQL
$sql = "INSERT INTO usuarios 
(nome, email, senha, endereco, endereco2, cidade, estado, cep)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

// Preparar statement
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar SQL: " . $conn->error);
}

// Bind dos parâmetros
$stmt->bind_param(
  "ssssssss",
  $nome,
  $email,
  $senha,
  $endereco,
  $endereco2,
  $cidade,
  $estado,
  $cep
);

// Executar
if ($stmt->execute()) {
    $usuario_id = $stmt->insert_id;
    
    // Criar página de sucesso com auto-login
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="refresh" content="2;url=../index.html">
        <title>Cadastro - Loja do Leleco</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <div class="alert alert-success text-center" role="alert">
                <h2>✅ Cadastro realizado com sucesso!</h2>
                <p>Bem-vindo à Loja do Leleco, <strong><?php echo htmlspecialchars($nome); ?></strong>!</p>
                <p>Você será redirecionado para a home em instantes...</p>
                <div class="spinner-border text-success mt-3" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </div>
        
        <script>
            // Salvar dados do usuário no localStorage (auto-login)
            const usuario = {
                id: <?php echo $usuario_id; ?>,
                nome: "<?php echo htmlspecialchars($nome); ?>",
                email: "<?php echo htmlspecialchars($email); ?>"
            };
            
            localStorage.setItem('usuarioLogado', JSON.stringify(usuario));
            
            // Redirecionar para a home (dupla garantia)
            setTimeout(function() {
                window.location.href = '../index.html';
            }, 2000);
        </script>
    </body>
    </html>
    <?php
} else {
    echo "❌ Erro ao cadastrar usuário: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>