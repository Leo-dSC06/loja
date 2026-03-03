<?php
session_start();
include "conexao.php";

// Verificar se os dados foram enviados
if (!isset($_POST['email']) || !isset($_POST['senha'])) {
    header("Location: ../login.html?erro=credenciais");
    exit();
}

$email = $_POST['email'];
$senha = $_POST['senha'];

// Buscar usuário no banco
$sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar SQL: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Usuário não encontrado
    header("Location: ../login.html?erro=nao_encontrado");
    exit();
}

$usuario = $result->fetch_assoc();

// Verificar senha
if (password_verify($senha, $usuario['senha'])) {
    // Login bem-sucedido!
    
    // Salvar dados na sessão PHP
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_email'] = $usuario['email'];
    
    // Criar página de sucesso que salva no localStorage e redireciona
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Login - Loja do Leleco</title>
    </head>
    <body>
        <h2>Login realizado com sucesso!</h2>
        <p>Redirecionando...</p>
        
        <script>
            // Salvar dados do usuário no localStorage
            const usuario = {
                id: <?php echo $usuario['id']; ?>,
                nome: "<?php echo $usuario['nome']; ?>",
                email: "<?php echo $usuario['email']; ?>"
            };
            
            localStorage.setItem('usuarioLogado', JSON.stringify(usuario));
            
            // Redirecionar para a home
            setTimeout(function() {
                window.location.href = '../Leleco/index.html';
            }, 1000);
        </script>
    </body>
    </html>
    <?php
    
} else {
    // Senha incorreta
    header("Location: ../login.html?erro=credenciais");
    exit();
}

$stmt->close();
$conn->close();
?>