<?php
session_start();
require 'db.php';

// RS02 e RS03: Apenas funcionários podem aceder
if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'funcionario') {
    header('Location: login.php');
    exit;
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $prioridade = $_POST['prioridade'] ?? '';

    // Validação básica no servidor (RS09)
    if ($titulo && $descricao && $categoria && $prioridade) {
        // RS04: PDO com prepared statements para evitar SQL Injection
        $stmt = $pdo->prepare("
            INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade, status) 
            VALUES (?, ?, ?, ?, ?, 'Pendente')
        ");
        
        if ($stmt->execute([$_SESSION['user_id'], $titulo, $descricao, $categoria, $prioridade])) {
            $sucesso = 'Chamado aberto com sucesso!';
        } else {
            $erro = 'Erro ao abrir o chamado.';
        }
    } else {
        $erro = 'Todos os campos são obrigatórios.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Novo Chamado</title>
</head>
<body>
    <h2>Abrir Novo Chamado</h2>
    <a href="funcionario_painel.php">Voltar ao Painel</a>
    <hr>

    <?php if ($erro) echo "<p style='color:red;'>$erro</p>"; ?>
    <?php if ($sucesso) echo "<p style='color:green;'>$sucesso</p>"; ?>

    <form method="post" action="novo_chamado.php">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Descrição do Problema:</label><br>
        <textarea name="descricao" rows="4" required></textarea><br><br>

        <label>Categoria:</label><br>
        <select name="categoria" required>
            <option value="hardware">Hardware</option>
            <option value="software">Software</option>
            <option value="rede">Rede</option>
            <option value="outros">Outros</option>
        </select><br><br>

        <label>Prioridade:</label><br>
        <select name="prioridade" required>
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select><br><br>

        <button type="submit">Enviar Chamado</button>
    </form>
</body>
</html>