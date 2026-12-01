<?php
session_start();
require 'db.php';

// Validação de acesso (RS02 e RS03)
if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'funcionario') {
    header('Location: login.php');
    exit;
}

// 🛡️ ETAPA 5: Garantir que o Token CSRF existe na sessão
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validar se recebemos um ID válido
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('ID inválido.');
}

// Buscar o chamado garantindo que pertence a este utilizador e está Pendente (Mitiga IDOR - RS06)
$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ? AND user_id = ? AND status = 'Pendente'");
$stmt->execute([$id, $_SESSION['user_id']]);
$chamado = $stmt->fetch();

if (!$chamado) {
    die('Erro: Chamado não encontrado, já em atendimento/resolvido, ou não tem permissão para aceder.');
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 🛡️ ETAPA 5: Validar Token CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Erro de segurança: Token CSRF inválido.');
    }

    // Lógica para Excluir
    if (isset($_POST['acao']) && $_POST['acao'] === 'excluir') {
        $stmt = $pdo->prepare("DELETE FROM tickets WHERE id = ?");
        if ($stmt->execute([$id])) {
            header('Location: funcionario_painel.php');
            exit;
        } else {
            $erro = 'Erro ao excluir o chamado.';
        }
    } 
    // Lógica para Atualizar
    elseif (isset($_POST['acao']) && $_POST['acao'] === 'atualizar') {
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria = $_POST['categoria'] ?? '';
        $prioridade = $_POST['prioridade'] ?? '';

        if ($titulo && $descricao && $categoria && $prioridade) {
            $stmt = $pdo->prepare("UPDATE tickets SET titulo = ?, descricao = ?, categoria = ?, prioridade = ? WHERE id = ?");
            if ($stmt->execute([$titulo, $descricao, $categoria, $prioridade, $id])) {
                $sucesso = 'Chamado atualizado com sucesso!';
                // Atualizar variáveis locais para refletir no formulário
                $chamado['titulo'] = $titulo;
                $chamado['descricao'] = $descricao;
                $chamado['categoria'] = $categoria;
                $chamado['prioridade'] = $prioridade;
            } else {
                $erro = 'Erro ao atualizar o chamado.';
            }
        } else {
            $erro = 'Todos os campos são obrigatórios.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Chamado</title>
</head>
<body>
    <h2>Editar Chamado #<?php echo $chamado['id']; ?></h2>
    <a href="funcionario_painel.php">Voltar ao Painel</a>
    <hr>

    <?php if ($erro) echo "<p style='color:red;'>$erro</p>"; ?>
    <?php if ($sucesso) echo "<p style='color:green;'>$sucesso</p>"; ?>

    <form method="post" action="editar.php?id=<?php echo $chamado['id']; ?>">
        <!-- 🛡️ ETAPA 5: Token CSRF -->
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($chamado['titulo']); ?>" required><br><br>

        <label>Descrição do Problema:</label><br>
        <textarea name="descricao" rows="4" required><?php echo htmlspecialchars($chamado['descricao']); ?></textarea><br><br>

        <label>Categoria:</label><br>
        <select name="categoria" required>
            <option value="hardware" <?php echo $chamado['categoria'] === 'hardware' ? 'selected' : ''; ?>>Hardware</option>
            <option value="software" <?php echo $chamado['categoria'] === 'software' ? 'selected' : ''; ?>>Software</option>
            <option value="rede" <?php echo $chamado['categoria'] === 'rede' ? 'selected' : ''; ?>>Rede</option>
            <option value="outros" <?php echo $chamado['categoria'] === 'outros' ? 'selected' : ''; ?>>Outros</option>
        </select><br><br>

        <label>Prioridade:</label><br>
        <select name="prioridade" required>
            <option value="baixa" <?php echo $chamado['prioridade'] === 'baixa' ? 'selected' : ''; ?>>Baixa</option>
            <option value="media" <?php echo $chamado['prioridade'] === 'media' ? 'selected' : ''; ?>>Média</option>
            <option value="alta" <?php echo $chamado['prioridade'] === 'alta' ? 'selected' : ''; ?>>Alta</option>
        </select><br><br>

        <button type="submit" name="acao" value="atualizar">Atualizar Chamado</button>
        <button type="submit" name="acao" value="excluir" style="background-color: darkred; color: white;" onclick="return confirm('Tem a certeza que deseja excluir este chamado?');">Excluir Chamado</button>
    </form>
</body>
</html>