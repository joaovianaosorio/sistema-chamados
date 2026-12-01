<?php
session_start();
require 'db.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha)) {
        $erro = 'Todos os campos são obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Formato de e-mail inválido.';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas não coincidem.';
    } else {
        // Verificar se o e-mail já existe (RF01)
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $erro = 'Este e-mail já está registado.';
        } else {
            // RS01: Hash seguro da senha
            $password_hash = password_hash($senha, PASSWORD_DEFAULT);
            
            // RS10: Perfil fixado como 'funcionario' no servidor para evitar escalonamento de privilégios
            $stmt = $pdo->prepare("INSERT INTO users (nome, email, password_hash, perfil) VALUES (?, ?, ?, 'funcionario')");
            
            if ($stmt->execute([$nome, $email, $password_hash])) {
                $sucesso = 'Cadastro realizado com sucesso! Já pode fazer login.';
            } else {
                $erro = 'Erro ao realizar o cadastro.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Funcionário</title>
</head>
<body>
    <h2>Cadastro de Novo Funcionário</h2>
    <a href="login.php">Voltar ao Login</a>
    <hr>

    <?php if ($erro) echo "<p style='color:red;'>$erro</p>"; ?>
    <?php if ($sucesso) echo "<p style='color:green;'>$sucesso</p>"; ?>

    <form method="post" action="cadastro.php">
        <label>Nome Completo:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <label>Confirmar Senha:</label><br>
        <input type="password" name="confirmar_senha" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>