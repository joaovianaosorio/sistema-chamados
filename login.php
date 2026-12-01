<?php
session_start();
require 'db.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare('SELECT id, nome, password_hash, perfil FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Segurança da sessão: Regenerar o ID após o login (RS08)
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['perfil'] = $user['perfil'];

            // Redirecionamento baseado no perfil (RF02)
            if ($user['perfil'] === 'administrador') {
                header('Location: admin_painel.php');
            } else {
                header('Location: funcionario_painel.php');
            }
            exit;
        } else {
            $erro = 'Credenciais inválidas.';
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Chamados</title>
</head>
<body>
    <h2>Login</h2>
    <?php if ($erro): ?>
        <p style="color: red;"><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <p>Ainda não tem conta? <a href="cadastro.php">Cadastre-se aqui</a></p>
        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Palavra-passe:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Entrar</button>
    </form>
</body>
</html>